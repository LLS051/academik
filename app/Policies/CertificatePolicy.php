<?php

namespace App\Policies;

use App\Enums\CertificateStatus;
use App\Enums\UserRole;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CertificatePolicy
{
    /**
     * Staff can open every certificate. Students only their own, and only
     * while it is authorized.
     */
    public function view(User $user, Certificate $certificate): Response
    {
        $canView = $user->role !== UserRole::Student
            || ($certificate->user_id === $user->id && $certificate->status === CertificateStatus::Issued);

        return $canView ? Response::allow() : Response::denyAsNotFound();
    }
}
