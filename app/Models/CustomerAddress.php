
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAddress extends Model
{
    protected $table = 'customer_addresses';

    // Table mein created_at aur updated_at nahi hain
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'label',
        'address_type',
        'recipient_name',
        'phone',
        'gst',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'postal_code',
        'country',
    ];

    /**
     * Address belongs to one User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
