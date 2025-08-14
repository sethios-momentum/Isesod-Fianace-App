<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\User;
use App\Notifications\NewAnnouncementNotification;
use Illuminate\Support\Facades\Log;

class AnnouncementService
{
    /**
     * Diffuse un communiqué aux utilisateurs cibles
     */
    public function publish(Announcement $announcement): void
    {
        $users = $this->getTargetUsers($announcement);
        //  $this->sendNotifications($users, $announcement);
    }

    /**
     * Récupère les utilisateurs cibles
     */
    protected function getTargetUsers(Announcement $announcement)
    {
        return match ($announcement->target_type) {
            // Cas où la cible est une filière
            \App\Models\Filiere::class => $announcement->target->students()->with('user')->get()->pluck('user'),

            // Cas où la cible est une promotion
            \App\Models\Promotion::class => $announcement->target->students()->with('user')->get()->pluck('user'),

            // Cas où la cible est un utilisateur spécifique
            \App\Models\User::class => collect([$announcement->target]),

            // Par défaut (rôle, etc.)
            default => User::role($announcement->target->name)->get()
        };
    }

    /**
     * Envoie les notifications
     */
    // protected function sendNotifications($users, Announcement $announcement): void
    // {
    //     foreach ($users as $user) {
    //         $user->notify(new NewAnnouncementNotification($announcement));

    //         // Pour le débogage :
    //         Log::info("Notification envoyée à {$user->email}");
    //     }
    // }
}
