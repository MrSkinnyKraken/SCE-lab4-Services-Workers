<?php

namespace App\Command;

use App\Service\RedisCacheManager;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsCommand(
    name: 'app:notify-new-users-worker',
    description: 'Worker command to process new user notifications from Redis queue.',
)]
class NotifyNewUsersWorkerCommand extends Command
{
    public function __construct(
        private readonly RedisCacheManager $redisCacheManager,
        private readonly MailerInterface $mailer
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $message = $this->redisCacheManager->dequeue('new_users_notifications');

        while ($message) {
            $output->writeln('Processing message: ' . $message);

            $decoded = json_decode($message, true);

            $subject = 'New User Notification';
            $body = 'A new user has visited the site.';

            if (isset($decoded['event']) && $decoded['event'] === 'new_car_created') {
                $carName = $decoded['car_name'] ?? 'Unknown';
                $carId = $decoded['car_id'] ?? 'Unknown';
                $subject = 'New Car Created';
                $body = "A new car has been created.\n\nCar ID: $carId\nCar Name: $carName";
            }

            $email = (new Email())
                ->from('arnau.faura@estudiants.urv.cat')
                ->to('arnau.faura@estudiants.urv.cat')
                ->subject($subject)
                ->text($body);

            try {
                $this->mailer->send($email);
                $output->writeln('Email sent successfully.');
            } catch (\Throwable $e) {
                $output->writeln('Failed to send email: ' . $e->getMessage());
            }

            $message = $this->redisCacheManager->dequeue('new_users_notifications');
        }

        $output->writeln('No more messages to process.');
        return Command::SUCCESS;
    }
}
