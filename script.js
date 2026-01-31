const createForm = document.querySelector('#addToDo form');
const createInput = document.querySelector('#newToDo');
const createFeedback = document.querySelector('#feedback');
const waitingToDo = document.querySelector('#waitingToDo ul');
const doneToDo = document.querySelector('#doneToDo ul');
let todos = {};

// TODO storage
function saveTodos() {
    localStorage.setItem('todos', JSON.stringify(todos));
}
function loadTodos() {
    const stored = localStorage.getItem('todos');
    try {
        todos = JSON.parse(stored || '{}');
    } catch (error) {}
    
    for (const [id, todo] of Object.entries(todos)) {
        const todoElem = createToDo(todo.value, id);
        if (todo.done) {
            doneToDo.appendChild(todoElem);
        } else {
            waitingToDo.appendChild(todoElem);
        }
    }
    saveTodos();
}
function setState(id, done) {
    if (!todos[id]) return;
    todos[id].done = done;
    saveTodos();
}


// TODO control
const todoTemplate = (ID, value) => {
    return `<form method="POST">
        <div class="input-group">
            <span class="input-group-text flex-grow-1">${value}</span>
            <input type="hidden" name="todoID" value="${ID}">
            <input type="hidden" name="todoValue" value="${value}">
            <input type="hidden" name="action" value="">
            <button type="submit" class="btn btn-outline-secondary"></button>
        </div>
    </form>`
}

function setFeedback(type, message = '') {
    createInput.classList.remove('is-valid', 'is-invalid')
    createFeedback.innerText = message
    switch (type) {
        case 'valid':
            createInput.classList.add('is-valid')
            createFeedback.className = 'valid-feedback'
            break
        case 'invalid':
             createInput.classList.add('is-invalid')
             createFeedback.className = 'invalid-feedback'
            break
    }
}

function generateRandomID(length) {
    return Math.random().toString(36).substr(2, length);
}

// Validation
function checkID(id) {
    return todos.hasOwnProperty(id)
}
function checkDuplicate(value) {
    return Object.values(todos).some(todo => todo.value === value)
}

let feedbackTimeout;
function setupCreate() {
    createInput.addEventListener('input', () => {
        clearTimeout(feedbackTimeout)
        setFeedback('none')
    })
    createForm.addEventListener('submit', (e) => {
        e.preventDefault()
        e.stopPropagation()
        clearTimeout(feedbackTimeout)
        setFeedback('none')

        createInput.focus()

        const todo = createInput.value.trim()
        if (!todo) {
            setFeedback('invalid', "Podaj zadanie do dodania.")
            return
        }
        if (checkDuplicate(todo)) {
            setFeedback('invalid', "Podane zadanie już istnieje.")
            return
        }
        const todoElem = createToDo(todo)
        waitingToDo.appendChild(todoElem)
        createInput.value = ''
        setFeedback('valid', 'Zadanie zostało dodane.')
        feedbackTimeout = setTimeout(() => {
            setFeedback('none')
        }, 3000)
    })
}

function generateUniqueID(length) {
    let id;
    do {
        id = generateRandomID(length);
    } while (checkID(id));
    return id;
}
function initNewToDo(value) {
    const ID = generateUniqueID(12)
    todos[ID] = {
        value: value,
        done: false
    }
    saveTodos()
    return ID
}
function createToDo(value, id = null) {
    const ID = id || initNewToDo(value)
    const todo = document.createElement('li')
    todo.classList.add('todo')
    todo.innerHTML = todoTemplate(ID, value)
    setAction(todos[ID].done ? 'restore' : 'finish', todo)

    todo.querySelector('form').addEventListener('submit', changeHandler)
    return todo
}
function changeHandler(submitEvent) {
    submitEvent.preventDefault()
    submitEvent.stopPropagation()
    const data = new FormData(submitEvent.target)

    const mode = data.get('action')

    const todo = submitEvent.target.parentElement
    if (mode == 'finish') finishToDo(todo)
    else restoreToDo(todo)
}
function getID(todo) {
    return todo.querySelector('input[name="todoID"]').value
}
function setAction(action, todo) {
    const input = todo.querySelector('input[name="action"]')
    const button = todo.querySelector('button')

    input.value = action
    button.innerText = action == 'finish' ? 'Zakończ' : 'Przywróć'
}
function finishToDo(todo) {
    setAction('restore', todo)
    setState(getID(todo), true)
    doneToDo.appendChild(todo)
}
function restoreToDo(todo) {
    setAction('finish', todo)
    setState(getID(todo), false)
    waitingToDo.appendChild(todo)
}

setupCreate()
document.querySelectorAll('.todo form')
    .forEach(todo => todo.addEventListener('submit', changeHandler));

// Wywołanie po inicjalizacji aby nie duplikować handlerów
loadTodos();

// Sidebar
const aside = document.querySelector('#appAside');
function setTabIndex() {
    if (window.innerWidth >= 768) {
        aside.removeAttribute('tabindex');
        return;
    }
    aside.setAttribute('tabindex', '-1');
}
setTabIndex();
window.addEventListener('resize', setTabIndex);

/*/ Obejście problemu z powrotem fokusu na przycisk otwierający sidebar /*/
/*/ w widoku mobilnym przy wybraniu sekcji poprzez link w sidebarze     /*/
const asideOpen = document.querySelector('[data-bs-toggle="offcanvas"]');
const originalFocus = asideOpen.focus;
asideOpen.focus = () => {};

const asideClose = aside.querySelector('button[data-bs-dismiss="offcanvas"]');
asideClose.addEventListener('click', () => { {
    if (window.innerWidth < 768) {
        originalFocus.call(asideOpen);
    }
}});
