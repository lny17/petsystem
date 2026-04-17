<?php

namespace App\Models;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id',
        'user_id',
        'staff_id',
        'appointment_date',
        'appointment_time',
        'service_type',
        'special_instructions',
        'status',
        'qr_code',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function pet()   { return $this->belongsTo(Pet::class); }
    public function user()  { return $this->belongsTo(User::class); }
    public function staff() { return $this->belongsTo(User::class, 'staff_id'); }

    public function getFormattedAppointmentTimeAttribute(): string
    {
        if (blank($this->appointment_time)) {
            return '';
        }

        return Carbon::parse($this->appointment_time)->format('g:i A');
    }

    public function generateQRCode(): void
    {
        $payload = json_encode([
            'appointment_id' => $this->id,
            'pet'            => $this->pet->name   ?? 'Unknown',
            'owner'          => $this->user->name  ?? 'Unknown',
            'service'        => $this->service_type,
            'date'           => $this->appointment_date?->format('Y-m-d'),
            'time'           => $this->appointment_time,
            'status'         => $this->status,
        ], JSON_UNESCAPED_SLASHES);

        $renderer = new ImageRenderer(
            new RendererStyle(280, 8),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        $this->qr_code = base64_encode($writer->writeString($payload));
        $this->saveQuietly();
    }
}
