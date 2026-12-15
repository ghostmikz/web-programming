<?php
class ManagerController extends Controller
{
    public function books(): void
    {
        $this->requireStaff('manager');
        $this->render('manager/books', ['title' => 'Номын удирдлага', 'books' => Book::search('', 'all'), 'categories' => Category::allWithCounts()]);
    }

    public function form(array $errors = [], ?array $old = null): void
    {
        $this->requireStaff('manager');
        $id = (int)($_GET['id'] ?? $_POST['book_id'] ?? 0);
        $book = $old;
        if ($book === null) {
            $book = ['book_id' => 0, 'isbn' => '', 'title' => '', 'description' => '', 'category_id' => '',
                'publisher' => '', 'published_year' => '', 'authors' => '', 'copies' => 1, 'cover' => null];
            if ($id) {
                $found = Book::find($id);
                if (!$found) {
                    $this->redirect('books');
                }
                $book = $found + ['copies' => $found['total']];
            }
        }
        $this->render('manager/form', ['title' => $id ? 'Ном засах' : 'Ном нэмэх', 'book' => $book,
            'categories' => Book::categories(), 'errors' => $errors]);
    }

    public function save(): void
    {
        $this->requireStaff('manager');
        $this->requirePost();
        $id = (int)($_POST['book_id'] ?? 0);
        $v = new Validator($_POST);
        $authors = array_values(array_unique(array_filter(array_map('trim', explode(',', $v->get('authors'))))));
        $isbn = str_replace('-', '', $v->get('isbn'));
        $categoryIds = array_column(Book::categories(), 'category_id');

        $v->required('isbn', 'ISBN')->isbn('isbn')
            ->required('title', 'Номын нэр')->length('title', 'Номын нэр', 1, 200)
            ->required('description', 'Агуулга')->length('description', 'Агуулга', 10, 5000)
            ->required('publisher', 'Хэвлэлийн газар')->length('publisher', 'Хэвлэлийн газар', 2, 100)
            ->intRange('published_year', 'Он', 1000, (int)date('Y'))
            ->intRange('copies', 'Хувь', 0, 50)
            ->custom(in_array((int)$v->get('category_id'), $categoryIds, false), 'category_id', 'Ангилал сонгоно уу.')
            ->custom(count($authors) > 0, 'authors', 'Дор хаяж нэг зохиолч оруулна уу.')
            ->custom(count(array_filter($authors, fn($a) => mb_strlen($a) > 100)) === 0, 'authors', 'Зохиолчийн нэр 100 тэмдэгтээс ихгүй.');
        if ($v->ok()) {
            $v->custom(!Book::isbnTaken($isbn, $id), 'isbn', 'Энэ ISBN-тэй ном бүртгэлтэй байна.');
        }

        $data = [
            'book_id' => $id, 'isbn' => $isbn, 'title' => $v->get('title'), 'description' => $v->get('description'),
            'category_id' => (int)$v->get('category_id'), 'publisher' => $v->get('publisher'),
            'published_year' => (int)$v->get('published_year'), 'authors' => $authors, 'copies' => (int)$v->get('copies'),
        ];
        $existing = $id ? Book::find($id) : null;
        $data['cover'] = $existing['cover'] ?? null;
        $newCover = null;
        $hasFile = ($_FILES['cover']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($hasFile && $v->ok()) {
            [$ok, $result] = Cover::store($_FILES['cover']);
            $v->custom($ok, 'cover', $ok ? '' : $result);
            if ($ok) {
                $newCover = $result;
            }
        }

        if (!$v->ok()) {
            Cover::remove($newCover);
            $data['authors'] = $v->get('authors');
            $this->form($v->errors, $data);
            return;
        }

        $oldCover = $data['cover'];
        if ($newCover) {
            $data['cover'] = $newCover;
        } elseif (!empty($_POST['remove_cover'])) {
            $data['cover'] = null;
        }
        $id = Book::save($id, $data);
        if ($oldCover && $oldCover !== $data['cover']) {
            Cover::remove($oldCover);
        }
        $this->flash('success', '"' . $data['title'] . '" номыг хадгаллаа.');
        $this->redirect('books');
    }

    public function delete(): void
    {
        $this->requireStaff('manager');
        $this->requirePost();
        $ok = Book::delete((int)($_POST['book_id'] ?? 0));
        $this->flash($ok ? 'success' : 'error', $ok ? 'Ном устгагдлаа.' : 'Захиалгын түүхтэй номыг устгах боломжгүй. Хувийн тоог 0 болгоно уу.');
        $this->redirect('books');
    }

    public function categorySave(): void
    {
        $this->requireStaff('manager');
        $this->requirePost();
        $id = (int)($_POST['category_id'] ?? 0);
        $v = new Validator($_POST);
        $v->required('name', 'Ангиллын нэр')->length('name', 'Ангиллын нэр', 2, 60);
        if ($v->ok()) {
            $v->custom(!Category::nameTaken($v->get('name'), $id), 'name', 'Ийм ангилал байна.');
        }
        if (!$v->ok()) {
            $this->flash('error', reset($v->errors));
        } else {
            Category::save($id, $v->get('name'));
            $this->flash('success', $id ? 'Ангиллын нэрийг өөрчиллөө.' : '"' . $v->get('name') . '" ангилал нэмэгдлээ.');
        }
        header('Location: ' . App::url('books') . '#categories');
        exit;
    }

    public function categoryDelete(): void
    {
        $this->requireStaff('manager');
        $this->requirePost();
        $ok = Category::delete((int)($_POST['category_id'] ?? 0));
        $this->flash($ok ? 'success' : 'error', $ok ? 'Ангилал устгагдлаа.' : 'Энэ ангилалд ном байгаа тул устгах боломжгүй.');
        header('Location: ' . App::url('books') . '#categories');
        exit;
    }

    public function staff(): void
    {
        $me = $this->requireStaff('manager');
        $errors = [];
        $old = [];
        if ($this->isPost()) {
            $this->requirePost();
            if (($_POST['action'] ?? '') === 'delete') {
                $id = (int)($_POST['staff_id'] ?? 0);
                $ok = $id !== $me['id'] && Staff::delete($id);
                $this->flash($ok ? 'success' : 'error', $ok ? 'Ажилтныг устгалаа.' : 'Энэ ажилтныг устгах боломжгүй (өөрийгөө эсвэл гүйлгээ хийсэн ажилтан).');
                $this->redirect('staff');
            }
            $v = new Validator($_POST);
            $v->required('full_name', 'Нэр')->length('full_name', 'Нэр', 2, 100)
                ->required('email', 'И-мэйл')->email('email')
                ->custom(in_array($_POST['role'] ?? '', ['worker', 'manager'], true), 'role', 'Эрх сонгоно уу.')
                ->password('password', 'password2');
            $email = mb_strtolower($v->get('email'));
            $v->custom(!Staff::findByEmail($email), 'email', 'Энэ и-мэйл бүртгэлтэй байна.');
            if ($v->ok()) {
                Staff::create($v->get('full_name'), $email, (string)$_POST['password'], $_POST['role']);
                $this->flash('success', 'Ажилтан нэмэгдлээ.');
                $this->redirect('staff');
            }
            $errors = $v->errors;
            $old = ['full_name' => $v->get('full_name'), 'email' => $email, 'role' => $_POST['role'] ?? 'worker'];
        }
        $this->render('manager/staff', ['title' => 'Ажилтнууд', 'staff' => Staff::all(), 'errors' => $errors, 'old' => $old, 'me' => $me]);
    }
}
