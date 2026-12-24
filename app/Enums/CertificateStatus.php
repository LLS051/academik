<?php

namespace App\Enums;

/**
 * "Pending" is not stored: it describes students without a certificate yet.
 */
enum CertificateStatus: string
{
    case Pending = 'pending';
    case Issued = 'issued';
    case Revoked = 'revoked';
}
