class TODOClient {
    async create(title) {
        return await this.#post({
            newToDo: title
        }).then(res => res.id ?? res.message ?? null);
    }
    async update(id, title) {
        return await this.#put({
            todoID: id,
            todoValue: title
        })
    }
    async finish(id) {
        return await this.#changeState(id, true)
    }
    async restore(id) {
        return await this.#changeState(id, false)
    }
    async delete(id) {
        return await this.#delete({
            todoID: id
        })
    }

    #changeState(id, done) {
        return this.#patch({
            todoID: id,
            action: done ? 'finish' : 'restore'
        })
    }

    async #post(data) {
        return await this.#fetch('POST', data)
    }
    async #put(data) {
        return await this.#fetch('PUT', data)
    }
    async #patch(data) {
        return await this.#fetch('PATCH', data)
    }
    async #delete(data) {
        return await this.#fetch('DELETE', data)
    }

    async #fetch(method, body) {
        return await fetch('/', {
            method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(body)
        }).then(res => res.json())
    }
}

document.addEventListener('DOMContentLoaded', () => {
    class TODOs {
        client = new TODOClient();
        
        // Create
        #createForm = document.querySelector('#addToDo form');
        #createInput = this.#createForm.querySelector('#newToDo');
        #createFeedback = this.#createForm.querySelector('#feedback');

        // Existing
        #waitingTODOs = document.querySelector('#waitingToDo ul');
        #doneTODOs = document.querySelector('#doneToDo ul');

        // Feedback
        #errorMessage = document.querySelector('#errorMessage');
        #fTimeout;
        #feedback(type, message = '') {
            this.#createInput.classList.remove('is-valid', 'is-invalid')
            this.#createFeedback.innerText = message
            switch (type) {
                case 'valid':
                    this.#createInput.classList.add('is-valid')
                    this.#createFeedback.className = 'valid-feedback'
                    break
                case 'invalid':
                    this.#createInput.classList.add('is-invalid')
                    this.#createFeedback.className = 'invalid-feedback'
                    break
            }
        }

        // Edit
        #modal = new bootstrap.Modal(document.querySelector('#editModal'))
        #modalInput = document.querySelector('#editModal #title')
        #modalError = document.querySelector('#editError')
        #modalSaveBtn = document.querySelector('#editModal .btn-primary')
        #currentEdit = null;

        async create() {
            clearTimeout(this.#fTimeout)
            this.#feedback('none')

            this.#createInput.focus()

            const newToDo = this.#createInput.value.trim()
            if (!newToDo) {
                this.#feedback('invalid', "Podaj zadanie do dodania.")
                return
            }

            const id = await this.client.create(newToDo).catch(() => null)
            if (!id) {
                this.#feedback('invalid', "Nie można dodać zadania. Spróbuj ponownie później.")
                return
            }
            if (typeof id === 'string') {
                this.#feedback('invalid', id)
                return
            }

            const todoElement = document.createElement('li')
            todoElement.classList.add('todo')
            todoElement.innerHTML = `<form method="POST">
                <div class="input-group">
                    <span class="input-group-text flex-grow-1">${newToDo}</span>
                    <input type="hidden" name="todoID" value="${id}">
                    <input type="hidden" name="todoValue" value="${newToDo}">
                    <input type="hidden" name="action" value="">
                    <button type="submit" class="btn btn-outline-secondary action" name="method" value="PATCH"></button>
                    <button type="submit" class="btn btn-outline-danger remove" name="method" value="DELETE" aria-label="Usuń zadanie"><i class="bi bi-trash" aria-hidden="true"></i></button>
                </div>
            </form>`

            this.#setAction('finish', todoElement)
            todoElement.querySelector('form').addEventListener('submit', (e) => this.#changeHandler(e))
            this.#initEdit(todoElement)
            this.#waitingTODOs.appendChild(todoElement)
            
            this.#createInput.value = ''
            this.#feedback('valid', 'Zadanie zostało dodane.')
            this.#fTimeout = setTimeout(() => {
                this.#feedback('none')
            }, 3000)
        }
        async update(todo) {
            this.#modalError.innerText = ''

            const id = todo.querySelector('input[name="todoID"]').value
            const title = this.#modalInput.value.trim()
            if (!title) {
                this.#modalError.innerText = "Nazwa zadania nie może być pusta."
                return
            }

            if (title === todo.querySelector('input[name="todoValue"]').value) {
                this.#modal.hide()
                this.#currentEdit = null
                return
            }

            const error = await this.client.update(id, title).then(() => false).catch(err => err.message || "Nie można edytować zadania. Spróbuj ponownie później.")
            if (error) {
                this.#modalError.innerText = error
                return
            }

            todo.querySelector('.input-group-text').innerText = title
            todo.querySelector('input[name="todoValue"]').value = title
            this.#modal.hide()
            this.#currentEdit = null
        }
        async finish(todo) {
            this.#errorMessage.innerText = ''
            
            const id = todo.querySelector('input[name="todoID"]').value
            
            const error = await this.client.finish(id).then(() => false).catch(err => err.message || "Nie można zakończyć zadania. Spróbuj ponownie później.")
            if (error) {
                this.#errorMessage.innerText = error
                return
            }

            this.#setAction('restore', todo)
            this.#doneTODOs.appendChild(todo)
        }
        async restore(todo) {
            this.#errorMessage.innerText = ''
            
            const id = todo.querySelector('input[name="todoID"]').value
            
            const error = await this.client.restore(id).then(() => false).catch(err => err.message || "Nie można przywrócić zadania. Spróbuj ponownie później.")
            if (error) {
                this.#errorMessage.innerText = error
                return
            }

            this.#setAction('finish', todo)
            this.#waitingTODOs.appendChild(todo)
        }
        async delete(todo) {
            this.#errorMessage.innerText = ''
            
            const id = todo.querySelector('input[name="todoID"]').value
            
            const error = await this.client.delete(id).then(() => false).catch(err => err.message || "Nie można usunąć zadania. Spróbuj ponownie później.")
            if (error) {
                this.#errorMessage.innerText = error
                return
            }

            todo.remove()
        }

        constructor() {
            this.#createForm.addEventListener('submit', (e) => {
                e.preventDefault()
                e.stopPropagation()
                this.create()
            })

            this.#createInput.addEventListener('input', () => {
                clearTimeout(this.#fTimeout)
                this.#feedback('none')
            })

            document.querySelectorAll('.todo form')
                .forEach(todo => {
                    todo.addEventListener('submit', (e) => this.#changeHandler(e))
                    this.#initEdit(todo)
                });

            this.#modalSaveBtn.addEventListener('click', () => this.update(this.#currentEdit))
        }
        
        #changeHandler(submitEvent) {
            submitEvent.preventDefault()
            submitEvent.stopPropagation()
            
            const data = new FormData(submitEvent.target)

            const mode = data.get('action')
            const isEdit = submitEvent.submitter.classList.contains('edit')
            if (isEdit) {
                this.#edit(submitEvent.target.parentElement)
                return
            }
            const isDelete = submitEvent.submitter.value === 'DELETE'
            const todo = submitEvent.target.parentElement
            if (isDelete) {
                this.delete(todo)
                return
            }

            if (mode == 'finish') this.finish(todo)
            else this.restore(todo)
        }
        #setAction(action, todo) {
            const input = todo.querySelector('input[name="action"]')
            const button = todo.querySelector('button[name="method"][value="PATCH"]')

            input.value = action
            button.setAttribute('aria-label', action == 'finish' ? 'Zakończ zadanie' : 'Przywróć zadanie')
            button.innerHTML = `<i class="bi bi-${action == 'finish' ? 'check' : 'x'}-square" aria-hidden="true"></i>`
        }
        #initEdit(todo) {
            const btn = document.createElement('button')
            btn.classList.add('btn', 'btn-outline-secondary', 'edit')
            btn.setAttribute('aria-label', 'Edytuj zadanie')
            btn.innerHTML = '<i class="bi bi-pencil" aria-hidden="true"></i>'

            todo.querySelector('.input-group').prepend(btn)
        }
        #edit(todo) {
            this.#modalError.innerText = ''
            this.#modalInput.value = todo.querySelector('.input-group-text').innerText
            this.#currentEdit = todo
            this.#modal.show()
        }
    }

    new TODOs()
});
