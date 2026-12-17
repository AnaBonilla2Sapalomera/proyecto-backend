<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Models\ArticleModel;
use App\Services\ImageService;
use App\Validators\ArticleValidator;
use Latte\Engine as Latte;

/**
 * Gestiona les accions relacionades amb els articles.
 */
class ArticleController
{
    /**
     * Inicialitza el model d'articles i la sessió.
     *
     * @param ArticleModel $articleModel model que consulta i modifica els articles
     * @param Session      $session      servei que comprova l'estat de la sessió
     * @param Flash        $flash        servei que desa missatges temporals per als formularis
     * @param ImageService $imageService servei que gestiona les imatges dels articles
     */
    public function __construct(
        private ArticleModel $articleModel,
        private Session $session,
        private Flash $flash,
        private ImageService $imageService,
        private Latte $latte,
    ) {}

    /**
     * Mostra la llista paginada d'articles.
     */
    public function index(): void
    {
        $pageSize = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
        if ($pageSize === false || $pageSize === null || $pageSize < 5 || $pageSize > 25) {
            $pageSize = 5;
        }

        $sort = $_GET['sort'] ?? 'created_at';
        if (!in_array($sort, ['created_at', 'title'], true)) {
            $sort = 'created_at';
        }

        $direction = $_GET['direction'] ?? 'desc';
        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        if ($page === null) {
            $page = 1;
        } elseif ($page === false || $page <= 0) {
            header('Location: /');

            return;
        }

        $search = trim($_GET['search'] ?? '');
        $articles = $this->articleModel->getPaginated($page, $pageSize, $sort, $direction, $search);

        if (empty($articles) && $page > 1) {
            header('Location: /');

            return;
        }

        $nextPageHasArticles = $this->articleModel->pageHasItems($page + 1, $pageSize, $search);

        $this->latte->render('articles.latte', [
            'articles' => $articles,
            'pageSize' => $pageSize,
            'sort' => $sort,
            'direction' => $direction,
            'search' => $search,
            'page' => $page,
            'nextPageHasArticles' => $nextPageHasArticles,
        ]);
    }

    /**
     * Mostra la pàgina d'un article.
     */
    public function articlePage(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $article = $id ? $this->articleModel->getById($id) : false;
        if (!$article) {
            header('Location: /');

            return;
        }

        $this->latte->render('article.latte', [
            'article' => $article,
        ]);
    }

    /**
     * Mostra el formulari per crear un article.
     */
    public function showCreate(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        $this->latte->render('create.latte', [
            'error' => $this->flash->get('error'),
            'old' => $this->flash->get('old', []),
        ]);
    }

    /**
     * Valida i desa un article nou.
     */
    public function create(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        $userId = $this->session->getUserId();
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        $old = [
            'title' => $title,
            'content' => $content,
        ];

        $validationError = ArticleValidator::articleError($title, $content);
        if ($validationError !== null) {
            $this->flash->set('error', $validationError);
            $this->flash->set('old', $old);
            header('Location: /article/create');

            return;
        }

        try {
            $filename = $this->imageService->upload($_FILES['medal'] ?? []);
        } catch (\RuntimeException $e) {
            $this->flash->set('error', $e->getMessage());
            $this->flash->set('old', $old);

            header('Location: /article/create');

            return;
        }

        // Crear l'article
        $this->articleModel->create(
            $userId,
            $title,
            $content,
            $filename
        );

        header('Location: /');
    }

    /**
     * Mostra el formulari per editar un article propi.
     */
    public function showEdit(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $userId = $this->session->getUserId();
        $article = $id ? $this->articleModel->getById($id) : false;
        if (!$article || (!$this->session->isAdmin() && $article->user_id !== $userId)) {
            header('Location: /');

            return;
        }

        $this->latte->render('edit.latte', [
            'article' => $article,
            'error' => $this->flash->get('error'),
            'old' => $this->flash->get('old', []),
        ]);
    }

    /**
     * Valida i actualitza un article propi.
     */
    public function update(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $userId = $this->session->getUserId();
        $article = $id ? $this->articleModel->getById($id) : false;
        if (!$article || (!$this->session->isAdmin() && $article->user_id !== $userId)) {
            header('Location: /');

            return;
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        $old = ['title' => $title, 'content' => $content];

        $validationError = ArticleValidator::articleError($title, $content);
        if ($validationError !== null) {
            $this->flash->set('error', $validationError);
            $this->flash->set('old', $old);
            header("Location: /article/edit?id=$id");

            return;
        }

        if (!$this->articleModel->update($id, $userId, $title, $content)) {
            $this->flash->set('error', "No s'ha pogut actualitzar l'article.");
            $this->flash->set('old', $old);
            header("Location: /article/edit?id=$id");

            return;
        }

        header('Location: /');
    }

    /**
     * Elimina un article propi.
     */
    public function delete(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            header('Location: /');

            return;
        }

        $userId = $this->session->getUserId();
        $this->articleModel->delete($id, $userId);

        header('Location: /');
    }
}
