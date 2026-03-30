<?php

namespace App\Notifications\Finance;

use App\Models\Finance\Budget;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BudgetThresholdReached extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Budget $budget,
        public int $percentage
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Budget Warning: {$this->budget->category->name}")
            ->line("Your spending for {$this->budget->category->name} has reached {$this->percentage}% of your {$this->budget->period} budget.")
            ->line('Limit: '.number_format($this->budget->amount, 2))
            ->line('Current Spending: '.number_format($this->budget->getCurrentSpending(), 2))
            ->action('View Dashboard', url('/finance'))
            ->line('Keep an eye on your expenses!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'budget_id' => $this->budget->id,
            'category_name' => $this->budget->category->name,
            'percentage' => $this->percentage,
            'amount' => $this->budget->amount,
            'current_spending' => $this->budget->getCurrentSpending(),
        ];
    }
}
