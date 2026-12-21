console.log('Cron job started at:', new Date().toISOString());

const APP_URL = process.env.APP_URL || 'https://ps-chritmas-sanda-app.onrender.com';
const HEALTH_PATH = process.env.HEALTH_PATH || '/up';

async function runTask() {
  try {
    console.log('Running scheduled task...');

    const url = APP_URL.replace(/\/$/, '') + HEALTH_PATH;
    const started = Date.now();

    // a sleeping Render app can take about a minute to wake, so wait up to 90 seconds
    const res = await fetch(url, { signal: AbortSignal.timeout(90000) });

    console.log(`Pinged ${url} -> ${res.status} in ${Date.now() - started} ms`);

    if (!res.ok) {
      throw new Error(`Unexpected status ${res.status}`);
    }

    console.log('Task completed successfully');
  } catch (error) {
    console.error('Task failed:', error);
    process.exit(1);
  }
}

runTask();