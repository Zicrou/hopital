<?php

namespace App\Jobs;

use App\Models\Appointment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class SendAppointmentVoiceReminder implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 20;

    public function __construct(public int $appointmentId) {}

    public function handle(): void
    {
        $appointment = Appointment::query()->with('patient')->find($this->appointmentId);

        if (! $appointment
            || $appointment->status !== 'scheduled'
            || ! $appointment->voice_reminder_consent
            || $appointment->reminder_status !== 'queued') {
            return;
        }

        if ($appointment->scheduled_at->isPast()) {
            $appointment->update(['reminder_status' => 'skipped']);

            return;
        }

        try {
            if (! config('services.twilio.configured')) {
                throw new RuntimeException('Twilio is not configured.');
            }

            if (! preg_match('/^\+[1-9]\d{7,14}$/', (string) $appointment->patient->phone)) {
                throw new RuntimeException('The patient phone number is not in international format.');
            }

            $message = 'Bonjour. Ceci est un rappel du cabinet. Vous avez un rendez-vous le '
                .$appointment->scheduled_at->format('d/m/Y')
                .' à '.$appointment->scheduled_at->format('H').' heures '
                .$appointment->scheduled_at->format('i')
                .'. Merci.';
            $twiml = '<Response><Say language="fr-FR">'
                .htmlspecialchars($message, ENT_XML1 | ENT_QUOTES, 'UTF-8')
                .'</Say></Response>';
            $accountSid = config('services.twilio.account_sid');

            Http::withBasicAuth($accountSid, config('services.twilio.auth_token'))
                ->asForm()
                ->connectTimeout(3)
                ->timeout(15)
                ->post(
                    "https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Calls.json",
                    [
                        'To' => $appointment->patient->phone,
                        'From' => config('services.twilio.from_number'),
                        'Twiml' => $twiml,
                    ],
                )
                ->throw();
        } catch (Throwable $exception) {
            $appointment->update(['reminder_status' => 'failed']);

            Log::error('Appointment voice reminder failed.', [
                'appointment_id' => $appointment->id,
                'exception' => $exception::class,
            ]);

            throw $exception;
        }

        $appointment->update([
            'reminder_status' => 'sent',
            'reminder_sent_at' => now(),
        ]);
    }
}
