<?php
class StaffController extends Controller
{
    public function desk(): void
    {
        $this->requireStaff();
        $q = mb_substr(trim($_GET['q'] ?? ''), 0, 30);
        $rows = $q !== '' ? Reservation::deskSearch($q) : Reservation::openAll();
        $this->render('staff/desk', ['title' => 'Ажилтны хэсэг', 'q' => $q, 'rows' => $rows]);
    }

    public function issue(): void
    {
        $staff = $this->requireStaff();
        $this->requirePost();
        [$ok, $msg] = Rental::issue((int)($_POST['reservation_id'] ?? 0), $staff['id']);
        $this->flash($ok ? 'success' : 'error', $msg);
        $this->redirect('desk', ['q' => $_POST['q'] ?? '']);
    }

    public function returnBook(): void
    {
        $staff = $this->requireStaff();
        $this->requirePost();
        [$ok, $msg] = Rental::returnBook((int)($_POST['rental_id'] ?? 0), $staff['id']);
        $this->flash($ok ? 'success' : 'error', $msg);
        $this->redirect('desk', ['q' => $_POST['q'] ?? '']);
    }

    public function topup(): void
    {
        $staff = $this->requireStaff();
        $this->requirePost();
        $v = new Validator($_POST);
        $v->required('phone', 'Утас')->phone('phone')
            ->required('amount', 'Дүн')->intRange('amount', 'Дүн', 1000, 500000);
        $member = $v->ok() ? Member::findByPhone($v->get('phone')) : null;
        if ($v->ok()) {
            $v->custom($member !== null, 'phone', 'Энэ утастай гишүүн олдсонгүй.');
        }
        if ($v->ok()) {
            $v->custom((bool)$member['is_verified'], 'phone', 'Гишүүний бүртгэл баталгаажаагүй байна.');
        }
        if (!$v->ok()) {
            $this->flash('error', reset($v->errors));
            $this->redirect('desk', ['topup' => $v->get('phone')]);
        }
        $amount = (int)$v->get('amount');
        Member::topUp((int)$member['member_id'], $amount, $staff['id']);
        $this->flash('success', $member['last_name'] . ' ' . $member['first_name'] . '-ийн дансыг ' . money($amount) . '-өөр цэнэглэлээ. Шинэ үлдэгдэл: ' . money((int)$member['balance'] + $amount) . '.');
        $this->redirect('desk', ['q' => $_POST['q'] ?? '']);
    }

    public function requests(): void
    {
        $this->requireStaff();
        $this->render('staff/requests', [
            'title' => 'Сунгах хүсэлтүүд',
            'pending' => Rental::pendingRequests(),
            'decided' => Rental::decidedRequests(),
        ]);
    }

    public function decide(): void
    {
        $staff = $this->requireStaff();
        $this->requirePost();
        $approve = ($_POST['decision'] ?? '') === 'approve';
        $x = Rental::decide((int)($_POST['request_id'] ?? 0), $staff['id'], $approve);
        if (!$x) {
            $this->flash('error', 'Хүсэлт олдсонгүй эсвэл аль хэдийн шийдвэрлэгдсэн.');
        } else {
            Mailer::send($x['email'], $x['first_name'], 'Сунгах хүсэлтийн хариу', e($x['message']));
            $this->flash('success', 'Хүсэлтийг ' . ($approve ? 'зөвшөөрлөө.' : 'татгалзлаа.'));
        }
        $this->redirect('requests');
    }
}
