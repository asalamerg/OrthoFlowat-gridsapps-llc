<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class Patient extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'password', 'created_at', 'updated_at', 'deleted_at',
    ];

    protected $casts = [
        'birth_date'                  => 'date',
        'total_points'                => 'integer',
        'custom_meta'                 => 'array',
        'clinical_data'               => 'array',
        'activation_token_expires_at' => 'datetime',
        'activated_at'                => 'datetime',
    ];

    public static $rules = [
        'name'                => 'required|string|max:255',
        'email'               => 'nullable|email|max:255',
        'phone'               => 'nullable|string|max:20',
        'password'            => 'nullable|string|min:6',
        'gender'              => 'nullable|in:male,female',
        'birth_date'          => 'nullable|date',
        'address'             => 'nullable|string',
        'blood_type'          => 'nullable|string|max:10',
        'allergies'           => 'nullable|string',
        'national_id'         => 'nullable|string|max:50',
        'emergency_contact'   => 'nullable|string|max:100',
        'notes'               => 'nullable|string',
        'source'              => 'nullable|string',
        'status'              => 'nullable|string',
        'preferred_language'  => 'nullable|string',
        'custom_meta'         => 'nullable|array',
        'clinical_data'       => 'nullable|array',
    ];

    // ── Relations ─────────────────────────────────────────────────────────

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /** The lead record this patient was converted from */
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    /** Dental invoices issued to this patient */
    public function dentalInvoices()
    {
        return $this->hasMany(DentalInvoice::class);
    }

    /** Follow-up tasks for this patient */
    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    /** Reward point transactions */
    public function rewardTransactions()
    {
        return $this->hasMany(RewardTransaction::class);
    }

    /** Notification logs (WhatsApp, SMS, email) */
    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    // ── Reward point helpers (unchanged from original) ────────────────────

    public function awardPoints($points, $rewardPointId = null, $notes = null, $reference = null)
    {
        $newBalance = $this->total_points + abs($points);

        $transaction = $this->rewardTransactions()->create([
            'reward_point_id' => $rewardPointId,
            'points'          => abs($points),
            'balance_after'   => $newBalance,
            'type'            => 'earn',
            'reference_type'  => $reference ? get_class($reference) : null,
            'reference_id'    => $reference ? $reference->id : null,
            'notes'           => $notes,
            'created_by'      => auth('admin')->id(),
        ]);

        $this->update(['total_points' => $newBalance]);

        return $transaction;
    }

    public function deductPoints($points, $notes = null, $reference = null)
    {
        $newBalance = max(0, $this->total_points - abs($points));

        $transaction = $this->rewardTransactions()->create([
            'reward_point_id' => null,
            'points'          => -abs($points),
            'balance_after'   => $newBalance,
            'type'            => 'redeem',
            'reference_type'  => $reference ? get_class($reference) : null,
            'reference_id'    => $reference ? $reference->id : null,
            'notes'           => $notes,
            'created_by'      => auth('admin')->id(),
        ]);

        $this->update(['total_points' => $newBalance]);

        return $transaction;
    }

    public function adjustPoints($points, $notes = null)
    {
        $newBalance = max(0, $this->total_points + $points);

        $transaction = $this->rewardTransactions()->create([
            'reward_point_id' => null,
            'points'          => $points,
            'balance_after'   => $newBalance,
            'type'            => 'adjustment',
            'notes'           => $notes,
            'created_by'      => auth('admin')->id(),
        ]);

        $this->update(['total_points' => $newBalance]);

        return $transaction;
    }

    // ── Activation ────────────────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function generateActivationToken(): string
    {
        $this->activation_token = bin2hex(random_bytes(32));
        $this->activation_token_expires_at = now()->addHours(48);
        $this->save();
        return $this->activation_token;
    }

    public function activate(): void
    {
        $this->status = 'active';
        $this->activation_token = null;
        $this->activation_token_expires_at = null;
        $this->activated_at = now();
        $this->save();
    }

    public function hasValidActivationToken(string $token): bool
    {
        if (!$this->activation_token || !$this->activation_token_expires_at) {
            return false;
        }
        if ($this->status === 'active') {
            return false;
        }
        if (now()->gt($this->activation_token_expires_at)) {
            return false;
        }
        return hash_equals($this->activation_token, $token);
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopePending($q)
    {
        return $q->where('status', 'pending');
    }

    public function scopeRejected($q)
    {
        return $q->where('status', 'rejected');
    }

    public function scopeSelection($q)
    {
        return $q->select([
            'id', 'name', 'email', 'phone', 'total_points', 'status',
        ]);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /** Full outstanding balance across all issued invoices */
    public function getOutstandingBalanceAttribute(): float
    {
        return (float) $this->dentalInvoices()
            ->whereIn('status', ['issued', 'partially_paid'])
            ->sum(\Illuminate\Support\Facades\DB::raw('total - paid_amount'));
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date
            ? $this->birth_date->age
            : null;
    }
}
