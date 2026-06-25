<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Authorization extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'documento_afiliado',
        'medical_service_id',
        'estado_autorizacion',
    ];

    /**
     * Get the medical service associated with the authorization.
     */
    public function medicalService()
    {
        return $this->belongsTo(MedicalService::class);
    }
}
