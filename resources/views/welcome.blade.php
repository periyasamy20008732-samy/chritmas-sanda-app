<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Happy New Year</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            background: #1B1145;
            color: #fff;
            font-family: system-ui, sans-serif;
            text-align: center;
            overflow-x: hidden;
        }

        .lights {
            display: flex;
            justify-content: space-around;
            padding-top: calc(12px + env(safe-area-inset-top));
        }

        .lights i {
            width: 16px;
            height: 22px;
            border-radius: 50%;
            background: var(--c);
            box-shadow: 0 0 16px var(--c);
            animation: blink 1.2s infinite alternate;
        }

        .lights i:nth-child(even) {
            margin-top: 14px;
            animation-delay: -1.2s;
        }

        main {
            max-width: 420px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        section[hidden],
        button[hidden] {
            display: none;
        }

        h1 {
            font-size: clamp(24px, 7vw, 32px);
            margin: 12px 0;
        }

        .big {
            font-size: clamp(72px, 28vw, 120px);
            font-weight: 900;
            color: #FFC247;
        }

        .emoji {
            font-size: 64px;
            margin: 8px 0;
        }

        .name {
            font-size: clamp(32px, 11vw, 44px);
            color: #FF5D8F;
            overflow-wrap: anywhere;
        }

        input,
        button {
            width: 100%;
            font: inherit;
            font-size: 17px;
            padding: 14px;
            margin-top: 12px;
        }

        input {
            background: #1B1145;
            color: #fff;
            border: 1px solid #8F7FD6;
            border-radius: 12px;
        }

        button {
            background: #4DE1C1;
            color: #1B1145;
            border: 0;
            border-radius: 30px;
            font-weight: 700;
            cursor: pointer;
        }

        .link {
            background: none;
            color: #4DE1C1;
        }

        .status {
            color: #BDB4E8;
            margin-top: 12px;
        }

        .confetti {
            position: fixed;
            top: -20px;
            width: 8px;
            height: 14px;
            pointer-events: none;
            animation: fall 4s linear forwards;
        }

        @keyframes blink {
            from {
                opacity: .25;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fall {
            to {
                transform: translateY(110vh) rotate(720deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .lights i {
                animation: none;
            }

            .confetti {
                display: none;
            }
        }
    </style>
</head>

<body>
    @php($year = now()->month === 12 ? now()->year + 1 : now()->year)

    <div class="lights">
        @foreach (range(0, 10) as $i)
            <i style="--c: {{ ['#FFC247', '#FF5D8F', '#4DE1C1', '#8FA8FF', '#FF8A4C'][$i % 5] }}"></i>
        @endforeach
    </div>

    <main>
        <section id="dashboard">
            <div class="emoji">🎆</div>
            <h1>Welcome to</h1>
            <div class="big">{{ $year }}</div>
            <button type="button" id="open">Send blessing</button>
        </section>

        <section id="formScreen" hidden>
            <h1>Who is this blessing for?</h1>
            <form id="form">
                <input name="name" placeholder="Enter name" maxlength="30" required>
                <input name="email" type="email" placeholder="Enter their email" required>
                <button>Submit</button>
            </form>
        </section>

        <section id="wish" hidden>
            <div class="emoji">🎂</div>
            <h1>Happy New Year {{ $year }}</h1>
            <div class="name" id="wishName"></div>
            <div class="emoji">🎉 🕯️ 🎈</div>
            <p class="status" id="status" role="status"></p>
            <button type="button" id="retry" hidden>Try again</button>
            <button type="button" class="link" id="back">Back to dashboard</button>
        </section>
    </main>

    <script>
        const $ = (id) => document.getElementById(id);
        let data;

        function show(id) {
            ['dashboard', 'formScreen', 'wish'].forEach((s) => $(s).hidden = s !== id);
        }

        function confetti() {
            const colors = ['#FFC247', '#FF5D8F', '#4DE1C1', '#8FA8FF'];
            for (let i = 0; i < 60; i++) {
                const piece = document.createElement('span');
                piece.className = 'confetti';
                piece.style.left = Math.random() * 100 + '%';
                piece.style.background = colors[i % 4];
                piece.style.animationDelay = Math.random() * 2 + 's';
                document.body.appendChild(piece);
                setTimeout(() => piece.remove(), 6500);
            }
        }

        async function sendMail() {
            $('retry').hidden = true;
            $('status').textContent = 'Sending email…';
            try {
                const res = await fetch(@json(route('blessing.send', [], false)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(data),
                });
                if (!res.ok) throw new Error();
                $('status').textContent = 'Email sent to ' + data.email;
            } catch (e) {
                $('status').textContent = 'Email not sent. Please try again.';
                $('retry').hidden = false;
            }
        }

        $('open').onclick = () => {
            $('form').reset();
            show('formScreen');
        };
        $('back').onclick = () => show('dashboard');
        $('retry').onclick = sendMail;

        $('form').onsubmit = (e) => {
            e.preventDefault();
            const name = e.target.elements.name.value.trim();
            if (!name) return;
            data = {
                name,
                email: e.target.elements.email.value.trim(),
                year: {{ $year }},
            };
            $('wishName').textContent = data.name;
            show('wish');
            confetti();
            sendMail();
        };
    </script>
</body>

</html>
