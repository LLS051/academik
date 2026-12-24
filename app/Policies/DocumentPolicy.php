<?php

namespace App\Policies;

use App\Enums\PublicationStatus;
use App\Enums\UserRole;
use App\Models\Document;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DocumentPolicy
{
    /**
     * Staff can open every document. Students only the published ones of the
     * courses they are enrolled in; the rest look as if they did not exist.
     */
    public function view(User $user, Document $document): Response
    {
        if ($user->role !== UserRole::Student) {
            return Response::allow();
        }

        $canView = $document->status === PublicationStatus::Published
            && $document->is_sample === $user->is_demo
            && $user->availableCourses()->whereKey($document->course_id)->exists();

        return $canView ? Response::allow() : Response::denyAsNotFound();
    }
}
