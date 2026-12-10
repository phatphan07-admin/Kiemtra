<?php
interface Notification
{
    public function send(string $msg): void;
}

class EmailNotification implements Notification
{
    public function send(string $msg): void
    {
        echo 'Gửi Email: ' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
    }
}

class SMSNotification implements Notification
{
    public function send(string $msg): void
    {
        echo 'Gửi SMS: ' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
    }
}