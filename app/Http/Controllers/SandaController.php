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
            return redirect()->route('sanda.view')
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
            return redirect()->route('sanda.view')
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

            return redirect()->route('sanda.view')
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
                        'content' => 'Hello '.$employee->name.
                            ', '.$selector->name.
                            ' has selected you as their Sanda.',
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

            return redirect()->route('sanda.view')
                ->with('warning', 'Sanda saved successfully and email sent, but SMS notification could not be sent.');
        }

        return redirect()->route('sanda.view')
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
}
