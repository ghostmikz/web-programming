<?php
class HomeController extends Controller
{
    private const FIELDS = ['all', 'title', 'content', 'author', 'isbn'];

    private function query(): array
    {
        $q = mb_substr(trim($_GET['q'] ?? ''), 0, 100);
        $field = in_array($_GET['field'] ?? '', self::FIELDS, true) ? $_GET['field'] : 'all';
        $hit = false;
        $books = Cache::remember('books:search:' . md5($field . '|' . mb_strtolower($q)), 300, fn() => Book::search($q, $field), $hit);
        return [$q, $field, $books, $hit];
    }

    public function index(): void
    {
        [$q, $field, $books, $hit] = $this->query();
        $this->render('home/index', ['title' => 'Ном хайх', 'q' => $q, 'field' => $field, 'books' => $books,
            'source' => ($hit ? Cache::driver() . ' cache' : 'MySQL')]);
    }

    public function search(): void
    {
        [$q, $field, $books, $hit] = $this->query();
        ob_start();
        require __DIR__ . '/../../Client/Pages/home/_results.php';
        $html = ob_get_clean();
        $this->json(['html' => $html, 'count' => count($books), 'source' => ($hit ? Cache::driver() . ' cache' : 'MySQL')]);
    }

    public function book(): void
    {
        $book = Book::find((int)($_GET['id'] ?? 0));
        if (!$book) {
            http_response_code(404);
            $this->flash('error', 'Ном олдсонгүй.');
            $this->redirect('home');
        }
        $copies = Auth::isStaff() ? Book::copies($book['book_id']) : [];
        $member = Auth::isMember() ? Member::find(Auth::user()['id']) : null;
        $this->render('home/book', ['title' => $book['title'], 'book' => $book, 'copies' => $copies, 'member' => $member]);
    }
}
