<?php

namespace App\Notifications;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DemandeNotification extends Notification
{
    use Queueable;

    protected $demande;
    protected $type; // 'creation', 'validation', 'rejet'

    /**
     * Create a new notification instance.
     */
    public function __construct(Demande $demande, $type)
    {
        $this->demande = $demande;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $message = '';
        $url = '';

        if ($this->type === 'creation') {
            $message = "Demande d'articles par " . ($this->demande->utilisateur->nom ?? 'Inconnu');
            $url = route('demandes.index');
        } elseif ($this->type === 'validation') {
            $message = "Demande d'article N° " . $this->demande->id . " a été validée";
            $url = route('demandes.mesdemandes');
        } elseif ($this->type === 'rejet') {
            $message = "Demande d'article N° " . $this->demande->id . " a été rejetée";
            $url = route('demandes.mesdemandes');
        }

        return [
            'demande_id' => $this->demande->id,
            'message' => $message,
            'url' => $url,
            'type' => $this->type,
            'time' => now()->toISOString(),
        ];
    }
}
