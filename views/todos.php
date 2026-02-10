<?php

class TODOs {
    private $user;

    public function __construct() {
        $this->user = $_SESSION['user_id'];
    }    

    public function getAll() {
        global $db;

        $user_id = $this->user;
        
        $todosResult = $db->query("SELECT id, title, completed FROM todos WHERE user_id = '$user_id'");
        $todos = $db->fetch_all($todosResult);

        $todos = array_map(function($todo) {
            $todo['completed'] = (bool)$todo['completed'];
            return $todo;
        }, $todos);

        $todos = array_reduce($todos, function($acc, $todo) {
            if ($todo['completed']) {
                $acc['done'][] = $todo;
            } else {
                $acc['waiting'][] = $todo;
            }
            return $acc;
        }, ['waiting' => [], 'done' => []]);

        return $todos;
    }

    public function create($title) {
        global $db;

        $user_id = $this->user;
        $title = $db->escape_string($title);

        if (empty($title)) {
            return ['success' => false, 'message' => 'Nazwa zadania nie może być pusta'];
        }

        $checkTodo = $db->query("SELECT id FROM todos WHERE user_id = '$user_id' AND title = '$title'");
        if ($checkTodo->num_rows > 0) {
            return ['success' => false, 'message' => 'Zadanie o takiej nazwie już istnieje'];
        }

        $insertTodo = "INSERT INTO todos (user_id, title) VALUES ('$user_id', '$title')";
        if (!$db->query($insertTodo)) {
            return ['success' => false, 'message' => 'Błąd bazy danych: ' . $db->error()];
        }

        return ['success' => true, 'id' => $db->insert_id()];
    }

    public function restore($id) {
        return $this->changeStatus($id, false);
    }
    public function finish($id) {
        return $this->changeStatus($id, true);
    }

    public function delete($id) {
        global $db;

        $user_id = $this->user;
        $id = (int)$id;

        $deleteTodo = "DELETE FROM todos WHERE id = '$id' AND user_id = '$user_id'";
        if (!$db->query($deleteTodo)) {
            return ['success' => false, 'message' => 'Błąd bazy danych: ' . $db->error()];
        }

        return ['success' => true];
    }
    public function update($id, $title) {
        global $db;

        $user_id = $this->user;
        $id = (int)$id;
        $title = $db->escape_string($title);

        $updateTodo = "UPDATE todos SET title = '$title' WHERE id = '$id' AND user_id = '$user_id'";
        if (!$db->query($updateTodo)) {
            return ['success' => false, 'message' => 'Błąd bazy danych: ' . $db->error()];
        }

        return ['success' => true];
    }

    private function changeStatus($id, $completed) {
        global $db;

        $user_id = $this->user;
        $id = (int)$id;
        $completed = $completed ? 1 : 0;

        $updateTodo = "UPDATE todos SET completed = '$completed' WHERE id = '$id' AND user_id = '$user_id'";
        if (!$db->query($updateTodo)) {
            return ['success' => false, 'message' => 'Błąd bazy danych: ' . $db->error()];
        }

        return ['success' => true];
    }
}

function todoTemplate($id, $value, $done) {
    ?>
    <li class="todo">
        <form method="POST" action="/" class="todo-item">
            <div class="input-group">
                <span class="input-group-text flex-grow-1"><?php echo htmlspecialchars($value); ?></span>
                <input type="hidden" name="todoID" value="<?php echo htmlspecialchars($id); ?>">
                <input type="hidden" name="todoValue" value="<?php echo htmlspecialchars($value); ?>">
                <input type="hidden" name="action" value="<?php echo $done ? 'restore' : 'finish'; ?>">
                <button type="submit" class="btn btn-outline-secondary action" name="method" value="PATCH" aria-label="<?php echo $done ? 'Przywróć zadanie' : 'Zakończ zadanie'; ?>"><i class="bi bi-<?php echo $done ? 'x' : 'check'; ?>-square" aria-hidden="true"></i></button>
                <button type="submit" class="btn btn-outline-danger remove" name="method" value="DELETE" aria-label="Usuń zadanie"><i class="bi bi-trash" aria-hidden="true"></i></button>
            </div>
        </form>
    </li>
    <?php
}

$todosClient = new TODOs();

$errorMessage = '';
function handleForm() {
    $result = handlePOST($_POST);
    global $errorMessage;
    if (!$result['success']) {
        $errorMessage = $result['message'] ?? 'Nieznany błąd';
    }
}
function handleAPI() {
    $data = json_decode(file_get_contents('php://input'), true);
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'POST':
            $data['action'] = 'create';
            break;
        case 'PUT':
            $data['action'] = 'update';
            break;
        case 'DELETE':
            $data['action'] = 'delete';
            break;
    }
    $result = handlePOST($data);
    header('Content-Type: application/json');
    http_response_code($result['success'] ? 200 : 400);
    echo json_encode($result);
    exit;
}
function handlePOST($data) {
    $user = $_SESSION['user_id'];
    $action = $data['action'];

    global $todosClient;
    switch ($action) {
        case 'create':
            return $todosClient->create($data['newToDo'] ?? '');
        case 'update':
            return $todosClient->update($data['todoID'] ?? '', $data['todoValue'] ?? '');
        case 'finish':
            return $todosClient->finish($data['todoID'] ?? '');
        case 'restore':
            return $todosClient->restore($data['todoID'] ?? '');
        case 'delete':
            return $todosClient->delete($data['todoID'] ?? '');
        default:
            return ['status' => 400, 'body' => ['message' => 'Invalid action']];
    }
    
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
        handleAPI();
    } else {
        if (isset($_POST['method'])) $_SERVER['REQUEST_METHOD'] = strtoupper($_POST['method']);
        handleForm();
    }
}

$todos = (new TODOs())->getAll();

class TodosView extends BaseView {   
    public function sidebar() {
        ?>
        <nav>
            <ul class="nav align-content-start">
                <li class="nav-item w-100" data-bs-dismiss="offcanvas" data-bs-target="#appAside">
                    <a class="nav-link px-3 py-2 rounded-1" href="#newToDo">Dodaj zadanie</a>
                </li>
                <li class="nav-item w-100" data-bs-dismiss="offcanvas" data-bs-target="#appAside">
                    <a class="nav-link px-3 py-2 rounded-1" href="#waitingToDo">Wszystkie</a>
                </li>
                <li class="nav-item w-100" data-bs-dismiss="offcanvas" data-bs-target="#appAside">
                    <a class="nav-link px-3 py-2 rounded-1" href="#waitingToDo">Nieukończone</a>
                </li>
                <li class="nav-item w-100" data-bs-dismiss="offcanvas" data-bs-target="#appAside">
                    <a class="nav-link px-3 py-2 rounded-1" href="#doneToDo">Ukończone</a>
                </li>
            </ul>
        </nav>
        <?php
    }

    public function main() {
        global $todos, $errorMessage;
        ?>
        <h1 class="visually-hidden">Lista zadań</h1>
        <noscript>
            <section class="mb-3 text-center text-danger">
                <p class="m-0 lh-sm">Twoja przeglądarka nie wspiera javascript lub jest on zablokowany.</p>
                <p class="m-0 lh-sm">Funkcjonalność aplikacji jest ograniczona.</p>
                <a class="text-danger link-offset-1" href="https://enablejavascript.net/">Zobacz jak włączyć javascript.</a>
            </section>
        </noscript>

        <section class="mb-3 text-center text-danger">
            <p class="m-0 lh-sm" id="errorMessage"><?php echo htmlspecialchars($errorMessage); ?></p>
        </section>

        <section id="addToDo" class="mb-3">
            <h2 class="h4">Dodaj zadanie</h2>
            <form method="POST" action="/" class="mb-3">
                <div class="input-group has-validation">
                    <input class="form-control" id="newToDo" type="text" name="newToDo" aria-label="Treść zadania" placeholder="Wykonać zadania z listy">
                    <button class="btn btn-outline-primary" type="submit" name="action" value="create">Dodaj</button>
                    <div id="feedback" class="invalid-feedback"></div>
                </div>
            </form>
        </section>

        <section id="waitingToDo" class="mb-3">
            <h2 class="h4">Zadania do zrobienia</h2>
            <ul class="d-flex flex-column gap-2 ps-0">
                <li class="note">Brak zadań do zrobienia</li>
                <?php 
                    foreach ($todos['waiting'] as $todo):
                        todoTemplate($todo['id'], $todo['title'], false);
                    endforeach; 
                ?>
            </ul>
        </section>

        <section id="doneToDo" class="mb-3">
            <h2 class="h4">Zrobione zadania</h2>
            <ul class="d-flex flex-column gap-2 ps-0">
                <li class="note">Brak ukończonych zadań</li>
                <?php 
                    foreach ($todos['done'] as $todo):
                        todoTemplate($todo['id'], $todo['title'], true);
                    endforeach; 
                ?>
            </ul>
        </section>

        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="editModalLabel">Edytuj zadanie</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label for="title" class="col-form-label">Zadanie:</label>
                                <input type="text" class="form-control" id="title">
                            </div>
                            <div class="alert alert-danger" role="alert" id="editError"></div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                        <button type="button" class="btn btn-primary">Zapisz zmiany</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    public function scripts() {
        return ['todos'];
    }
}

