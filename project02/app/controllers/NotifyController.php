<?php
class NotifyController extends Controller
{
    public function stream(): void
    {
        $user = Auth::user();
        session_write_close();
        if (!$user) {
            http_response_code(401);
            return;
        }

        header('Content-Type: text/event-stream; charset=utf-8');
        header('Cache-Control: no-cache');
        header('X-Accel-Buffering: no');
        set_time_limit(0);
        while (ob_get_level() > 0) {
            ob_end_flush();
        }

        echo "retry: 3000\n\n";
        flush();
        $started = time();
        while (time() - $started < 25 && !connection_aborted()) {
            $items = Notification::newFor($user);
            foreach ($items as $n) {
                echo 'id: ' . $n['notification_id'] . "\n";
                echo 'data: ' . json_encode([
                    'id' => (int)$n['notification_id'],
                    'message' => $n['message'],
                    'link' => $n['link'],
                    'time' => date('H:i', strtotime($n['created_at'])),
                ], JSON_UNESCAPED_UNICODE) . "\n\n";
            }
            if ($items) {
                Notification::markSeen($user, (int)end($items)['notification_id']);
            } else {
                echo ": ping\n\n";
            }
            flush();
            sleep(2);
        }
    }
}
