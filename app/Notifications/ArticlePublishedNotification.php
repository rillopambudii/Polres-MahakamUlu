<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ArticlePublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public Article $article)
    {
    }

    /** @return array<int,string> */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Artikel Anda telah tayang')
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Artikel Anda "'.$this->article->title.'" sekarang sudah tayang.')
            ->action('Lihat Artikel', $this->article->publicUrl())
            ->line('Terima kasih telah berkontribusi.');
    }

    /** @return array<string,mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'title' => $this->article->title,
            'message' => 'Artikel "'.$this->article->title.'" telah tayang.',
        ];
    }
}
