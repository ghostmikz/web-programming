<?php
class AuthController extends Controller
{
    public function register(): void
    {
        if (Auth::user()) {
            $this->redirect('home');
        }
        $errors = [];
        $old = [];
        if ($this->isPost()) {
            $this->requirePost();
            $v = new Validator($_POST);
            $v->required('last_name', 'Овог')->name('last_name', 'Овог')
                ->required('first_name', 'Нэр')->name('first_name', 'Нэр')
                ->required('register_no', 'Регистрийн дугаар')->registerNo('register_no')
                ->required('phone', 'Утас')->phone('phone')
                ->required('email', 'И-мэйл')->email('email')->length('email', 'И-мэйл', 5, 120)
                ->required('address', 'Гэрийн хаяг')->length('address', 'Гэрийн хаяг', 5, 255)
                ->password('password', 'password2');

            $data = [
                'last_name' => $v->get('last_name'),
                'first_name' => $v->get('first_name'),
                'register_no' => mb_strtoupper($v->get('register_no')),
                'phone' => $v->get('phone'),
                'email' => mb_strtolower($v->get('email')),
                'address' => $v->get('address'),
                'password' => (string)($_POST['password'] ?? ''),
            ];
            $v->custom(!Member::exists('email', $data['email']), 'email', 'Энэ и-мэйл бүртгэлтэй.')
                ->custom(!Member::exists('phone', $data['phone']), 'phone', 'Энэ утас бүртгэлтэй.')
                ->custom(!Member::exists('register_no', $data['register_no']), 'register_no', 'Энэ регистр бүртгэлтэй.');

            if ($v->ok()) {
                $token = Member::create($data);
                $link = rtrim(App::$config['base_url'], '/') . '/' . App::url('verify', ['token' => $token]);
                $html = 'Сайн байна уу, ' . e($data['first_name']) . '!<br><br>'
                    . 'Онлайн номын санд бүртгүүлсэнд баярлалаа. Бүртгэлээ баталгаажуулахын тулд доорх холбоос дээр дарна уу:<br>'
                    . '<a href="' . e($link) . '">' . e($link) . '</a><br><br>'
                    . 'Баталгаажуулсны дараа таны виртуал дансанд ' . money(App::rule('signup_bonus')) . ' орно.';
                $sent = Mailer::send($data['email'], $data['first_name'], 'Бүртгэлээ баталгаажуулна уу', $html);
                $this->flash($sent ? 'success' : 'error', $sent
                    ? 'Бүртгэл амжилттай. ' . $data['email'] . ' хаяг руу илгээсэн холбоосоор бүртгэлээ баталгаажуулна уу.'
                    : 'Бүртгэл үүссэн боловч мэйл илгээж чадсангүй. Номын санд хандана уу.');
                $this->redirect('login');
            }
            $errors = $v->errors;
            $old = $data;
            unset($old['password']);
        }
        $this->render('auth/register', ['title' => 'Бүртгүүлэх', 'errors' => $errors, 'old' => $old]);
    }

    public function verify(): void
    {
        $token = (string)($_GET['token'] ?? '');
        $m = preg_match('/^[a-f0-9]{64}$/', $token) ? Member::verify($token) : null;
        if ($m) {
            $this->flash('success', 'Бүртгэл баталгаажлаа! Таны дансанд ' . money(App::rule('signup_bonus')) . ' цэнэглэгдлээ. Одоо нэвтэрнэ үү.');
        } else {
            $this->flash('error', 'Баталгаажуулах холбоос хүчингүй эсвэл аль хэдийн ашиглагдсан байна.');
        }
        $this->redirect('login');
    }

    public function login(): void
    {
        if (Auth::user()) {
            $this->redirect(Auth::isStaff() ? 'desk' : 'account');
        }
        $as = ($_GET['as'] ?? $_POST['as'] ?? 'member') === 'staff' ? 'staff' : 'member';
        $error = '';
        $email = '';
        if ($this->isPost()) {
            $this->requirePost();
            $email = mb_strtolower(trim($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if (Auth::tooManyAttempts()) {
                $error = 'Олон удаа буруу оролдлоо. 5 минутын дараа дахин оролдоно уу.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
                $error = 'И-мэйл болон нууц үгээ зөв оруулна уу.';
            } else {
                $user = $as === 'staff' ? Staff::findByEmail($email) : Member::findByEmail($email);
                if (!$user || !password_verify($password, $user['password_hash'])) {
                    Auth::failedAttempt();
                    $error = 'И-мэйл эсвэл нууц үг буруу байна.';
                } elseif ($as === 'member' && !$user['is_verified']) {
                    $error = 'Бүртгэл баталгаажаагүй байна. И-мэйлээ шалгана уу.';
                } else {
                    unset($_SESSION['login_attempts']);
                    Auth::login($as, $user);
                    $this->redirect($as === 'staff' ? ($user['role'] === 'manager' ? 'books' : 'desk') : 'account');
                }
            }
        }
        $this->render('auth/login', ['title' => 'Нэвтрэх', 'as' => $as, 'error' => $error, 'email' => $email]);
    }

    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        $this->flash('success', 'Системээс гарлаа.');
        $this->redirect('home');
    }
}
