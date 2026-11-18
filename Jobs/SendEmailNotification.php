<?php

namespace App\Apps\NiurenBoxcode\Jobs;

use App\Apps\NiurenBoxcode\Mail\NotificationMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * 盒码 · 邮件通知发送 Job
 *
 * 异步发送通知邮件，不阻塞主请求线程。
 */
class SendEmailNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 30;

    /**
     * @param int|array $userIds  接收通知的用户ID（单个或数组）
     * @param string    $title    通知标题
     * @param string    $content  通知内容
     * @param string    $link     相关链接（可选）
     */
    public function __construct(
        public int|array $userIds,
        public string $title,
        public string $content,
        public string $link = '',
    ) {}

    public function handle(): void
    {
        $userIds = is_array($this->userIds) ? $this->userIds : [$this->userIds];

        // 查询用户邮箱（排除 user_id=0 的系统用户）
        $userIds = array_filter($userIds, fn($id) => $id > 0);
        if (empty($userIds)) {
            return;
        }

        // 框架 users 表无 name 列，使用 username/nickname
        $users = \App\Models\User::whereIn('id', $userIds)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get(['id', 'email', 'username', 'nickname']);

        if ($users->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            try {
                $receiverName = $user->nickname !== '' && $user->nickname !== null
                    ? $user->nickname
                    : $user->username;
                Mail::to($user->email)
                    ->send(new NotificationMail($receiverName, $this->title, $this->content, $this->link));
            } catch (\Throwable $e) {
                Log::warning("盒码邮件发送失败: userId={$user->id}, email={$user->email}, err=" . $e->getMessage());
            }
        }
    }
}