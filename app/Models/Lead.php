<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'company_name',
        'interest',
        'message',
        'source_page',
    ];

    /**
     * Helper: Newly created lead ko browser console me log kare.
     *
     * Usage (controller me):
     *   $lead = Lead::create($validated);
     *   Lead::logToConsole($lead);
     *
     * Note: Production me console log disable rahega.
     */
    public static function logToConsole($lead): void
    {
        try {
            // Production environment me kuch mat karo
            if (app()->environment('production')) {
                return;
            }

            // Model instance ko array me convert karo
            if ($lead instanceof self) {
                $data = $lead->toArray();
            } else {
                $data = (array) $lead;
            }

            $json = json_encode($data);

            // Simple console.log script echo karo
            echo "<script>console.log('Lead data:', {$json});</script>";
        } catch (\Throwable $e) {
            // Agar koi error aaye to silently ignore
        }
    }
}
