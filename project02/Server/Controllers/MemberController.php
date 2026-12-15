<?php
class MemberController extends Controller
{
    public function account(): void
    {
        $user = $this->requireMember();
        $member = Member::find($user['id']);
        $this->render('member/account', [
            'title' => 'Миний булан',
            'member' => $member,
            'history' => Reservation::forMember($user['id']),
            'transactions' => Transaction::forMember($user['id']),
        ]);
    }

    public function reserve(): void
    {
        $user = $this->requireMember();
        $this->requirePost();
        $bookId = (int)($_POST['book_id'] ?? 0);
        [$ok, $result] = Reservation::create(Member::find($user['id']), $bookId);
        if ($ok) {
            $this->flash('success', 'Захиалга амжилттай! Захиалгын дугаар: ' . order_no($result) . '. '
                . App::rule('reservation_hours') . ' цагийн дотор номын сангаас очиж авна уу.');
            $this->redirect('account');
        }
        $this->flash('error', $result);
        $this->redirect('book', ['id' => $bookId]);
    }

    public function cancel(): void
    {
        $user = $this->requireMember();
        $this->requirePost();
        $ok = Reservation::cancel($user['id'], (int)($_POST['reservation_id'] ?? 0));
        $this->flash($ok ? 'success' : 'error', $ok ? 'Захиалга цуцлагдлаа.' : 'Захиалгыг цуцлах боломжгүй.');
        $this->redirect('account');
    }

    public function extend(): void
    {
        $user = $this->requireMember();
        $this->requirePost();
        $v = new Validator($_POST);
        $v->required('reason', 'Шалтгаан')->length('reason', 'Шалтгаан', 5, 255);
        if (!$v->ok()) {
            $this->flash('error', reset($v->errors));
            $this->redirect('account');
        }
        [$ok, $msg] = Rental::requestExtension($user['id'], (int)($_POST['rental_id'] ?? 0), $v->get('reason'));
        $this->flash($ok ? 'success' : 'error', $msg);
        $this->redirect('account');
    }
}
