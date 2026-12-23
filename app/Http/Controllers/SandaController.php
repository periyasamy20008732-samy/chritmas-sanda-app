<?php

namespace App\Http\Controllers;

use App\Mail\SandaSelected;
use App\Models\Sanda;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class SandaController extends Controller
{
    // Select Sanda page: all employees except the logged-in person
    public function create(Request $request)
    {
        if (Sanda::where('user_id', $request->user()->id)->exists()) {
            return redirect()
                ->route('sanda.view')
                ->with('info', 'You have already selected a Sanda.');
        }

        $employees = User::where('id', '!=', $request->user()->id)
            ->where('role', 'employee')
            ->orderBy('name')
            ->get(['id', 'name', 'employee_code']);

        return view('sanda.select', compact('employees'));
    }

    public function store(Request $request)
    {
        if (Sanda::where('user_id', $request->user()->id)->exists()) {
            return redirect()
                ->route('sanda.view')
                ->with('info', 'You have already selected a Sanda.');
        }

        $data = $request->validate([
            'employee_id' => [
                'required',
                'exists:users,id',
                Rule::notIn([$request->user()->id]),
            ],
        ]);

        $selector = $request->user();
        $employee = User::findOrFail($data['employee_id']);

        Sanda::create([
            'user_id' => $request->user()->id,
            'employee_id' => $data['employee_id'],
        ]);

        // Existing email notification
        try {
            Mail::to($employee->email)->send(
                new SandaSelected($selector, $employee)
            );
        } catch (Throwable $exception) {
            Log::error('Failed to send Sanda selection email.', [
                'selector_id' => $selector->id,
                'employee_id' => $employee->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('sanda.view')
                ->with('warning', 'Sanda saved successfully, but the notification email could not be sent.');
        }

        // New Brevo SMS notification
        try {
            if (! empty($employee->mobile)) {
                // Remove spaces and special characters
                $mobile = preg_replace('/\D/', '', $employee->mobile);

                // Add India country code if only 10 digits are stored
                if (strlen($mobile) === 10) {
                    $mobile = '91'.$mobile;
                }

                $response = Http::withHeaders([
                    'api-key' => config('services.brevo.api_key'),
                    'accept' => 'application/json',
                ])->post(
                    'https://api.brevo.com/v3/transactionalSMS/send',
                    [
                        'sender' => config('services.brevo.sms_sender'),
                        'recipient' => $mobile,
                        'content' => 'Hello '.$employee->name
                            .', '.$selector->name
                            .' has selected you as their Sanda.',
                        'type' => 'transactional',
                    ]
                );

                $response->throw();

                Log::info('Sanda selection SMS sent successfully.', [
                    'employee_id' => $employee->id,
                    'mobile' => $mobile,
                    'response' => $response->json(),
                ]);
            } else {
                Log::warning('Sanda selection SMS skipped: employee mobile number is missing.', [
                    'employee_id' => $employee->id,
                ]);
            }
        } catch (Throwable $exception) {
            Log::error('Failed to send Sanda selection SMS.', [
                'selector_id' => $selector->id,
                'employee_id' => $employee->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('sanda.view')
                ->with('warning', 'Sanda saved successfully and email sent, but SMS notification could not be sent.');
        }

        return redirect()
            ->route('sanda.view')
            ->with('success', 'Sanda saved successfully. Notification email and SMS were sent.');
    }

    // View Sanda page: the logged-in person's saved selections
    public function index(Request $request)
    {
        $sandas = Sanda::with('employee:id,name,employee_code')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('sanda.view', compact('sandas'));
    }

    public const QUOTES = [
        'Some people make our days special, some memories make our lives beautiful. May this new year bring more beautiful moments.',
        "I don't need a perfect year. I just wish for genuine smiles, peaceful days, meaningful relationships, and people who stay.",
        'May this year bring the people we love closer and give us countless reasons to smile.',
    ];

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:30',
            'email' => 'required|email',
            'year' => 'required|integer|between:2027,2100',
        ]);

        $name = e($data['name']);
        $year = $data['year'];
        $quotes = '';

        foreach (self::QUOTES as $text) {
            $quotes .= "<p style='margin:0 0 12px;line-height:1.6'>".e($text).'</p>';
        }

        $script = "font-family:'Dancing Script','Segoe Script','Brush Script MT',cursive;font-weight:700";
        $serif = "font-family:Georgia,'Times New Roman',serif";
        $page = 'background-color:#FFF3DC;background-image:linear-gradient(160deg,#FFFBF0,#FDEBCB);vertical-align:top;text-align:center;padding:24px 16px';

        $html = <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
            <style>
              @media only screen and (max-width:600px) {
                .page { display:block !important; width:auto !important; border-left:0 !important; }
              }
            </style>
            </head>
            <body style="margin:0;padding:16px 8px;background:#F4F4F4">
            <table role="presentation" align="center" width="100%" cellpadding="0" cellspacing="0"
                   style="max-width:720px;margin:0 auto;border-collapse:collapse;border:6px solid #ffffff;color:#1F1A17">
              <tr>
                <!-- Left page: celebration -->
                <td class="page" width="50%" style="$page">
                  <div style="font-size:52px;line-height:1.3">🎆 🎇 🎆</div>
                  <div style="font-size:44px;line-height:1.3">🎈🎈🎈</div>
                  <div style="display:inline-block;margin:20px 0;background:#FFFDF6;border:3px solid #D99A1E;border-top:14px solid #D99A1E;border-radius:8px;padding:14px 34px">
                    <div style="$script;font-size:28px">Welcome</div>
                    <div style="$script;font-size:44px;line-height:1.1;color:#C8102E">New Year<br>$year</div>
                    <div style="color:#C8102E;font-size:22px">♡</div>
                  </div>
                  <div style="font-size:52px">⏰</div>
                  <div style="font-size:28px;margin-top:12px">✨ 🎊 ✨ 🎊 ✨</div>
                </td>

                <!-- Right page: the wish -->
                <td class="page" width="50%" style="$page;border-left:2px solid #E8CF9C">
                  <div style="text-align:right;font-size:36px">🎀</div>
                  <div style="$serif;font-style:italic;font-size:19px">Dear</div>
                  <div style="$script;font-size:34px;color:#C8102E">$name</div>
                  <div style="$serif;font-style:italic;font-size:18px;line-height:1.6;margin:14px 0">
                    May this<br>
                    <span style="$script;font-style:normal;font-size:34px;color:#C8102E">New Year</span><br>
                    bring new happiness,<br>new opportunities,<br>new achievements<br>
                    and lots of success<br>into your life.
                  </div>
                  <div style="$script;font-size:24px">Wishing you a Very</div>
                  <div style="$script;font-size:46px;line-height:1.15;color:#C8102E">
                    <span style="color:#E08A00">Happy</span><br>New Year
                  </div>
                  <div style="font-size:30px;margin-top:8px">🥂</div>
                </td>
              </tr>
              <tr>
                <td colspan="2" style="background:#FFFBF0;border-top:3px solid #D99A1E;padding:24px;text-align:center;$serif;font-size:16px">
                  <div style="$script;font-size:28px;color:#C8102E;margin-bottom:12px">Heart-touching wishes ❤️</div>
                  $quotes
                </td>
              </tr>
            </table>
            </body>
            </html>
            HTML;

        $response = Http::withHeaders(['api-key' => config('services.brevo.api_key')])
            ->acceptJson()
            ->timeout(15)
            ->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => config('services.brevo.sender_name'),
                    'email' => config('services.brevo.sender_email'),
                ],
                'to' => [['email' => $data['email'], 'name' => $data['name']]],
                'subject' => "Happy New Year $year, {$data['name']}!",
                'htmlContent' => $html,
            ]);

        if ($response->failed()) {
            Log::error('Brevo mail failed', ['body' => $response->body()]);

            return response()->json(['message' => 'Mail not sent'], 502);
        }

        return response()->json(['message' => 'Blessing sent']);
    }
}
