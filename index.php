<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dark PHP To-Do List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #121212;
      color: #e0e0e0;
    }

    .todo-container {
      max-width: 700px;
      margin: 2rem auto;
      padding: 2rem;
      background: #1f1f1f;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    }

    .list-group-item {
      background: #353535ff;
      color: #fff;
      border: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem;
    }

    .completed {
      text-decoration: line-through;
      color: #888 !important;
    }

    .drag-over {
      background: #444 !important;
    }

    .priority-badge {
      font-size: 0.75rem;
      margin-left: 1rem;
    }

    .task-content {
      flex-grow: 1;
      cursor: pointer;
    }

    .task-actions button {
      margin-left: 0.5rem;
    }
  </style>
</head>

<body>
  <div class="todo-container">
    <h2 class="text-center mb-4">Srwrs To-Do To-Do To-Do </h2>
    <form id="taskForm" class="d-flex gap-2 mb-4">
      <input type="text" id="taskInput" class="form-control" placeholder="New task..." required>
      <select id="priority" class="form-select w-auto">
        <option value="Low">Low</option>
        <option value="Medium" selected>Medium</option>
        <option value="High">High</option>
      </select>
      <button class="btn btn-primary" type="submit">Add</button>
    </form>

    <ul class="list-group" id="taskList"></ul>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const taskForm = document.getElementById('taskForm');
      const taskInput = document.getElementById('taskInput');
      const priorityInput = document.getElementById('priority');
      const taskList = document.getElementById('taskList');

      // Load existing tasks
      fetch('get_tasks.php')
        .then(res => res.json())
        .then(tasks => {
          tasks.forEach(task => addTaskToDOM(task));
        });

      taskForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const content = taskInput.value.trim();
        const priority = priorityInput.value;

        if (content === '') return;

        const formData = new FormData();
        formData.append('content', content);
        formData.append('priority', priority);

        fetch('save_task.php', {
          method: 'POST',
          body: formData
        })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              const task = {
                id: data.id,
                content,
                priority,
                created_at: new Date().toISOString()
              };
              addTaskToDOM(task);
              notifyUser("Task Added", content);
            }
          });

        taskInput.value = '';
      });

      function addTaskToDOM(task) {
        const li = document.createElement('li');
        li.className = 'list-group-item';
        li.setAttribute('draggable', true);
        li.dataset.id = task.id;

        const contentSpan = document.createElement('span');
        contentSpan.textContent = task.content;
        contentSpan.className = 'task-content';
        contentSpan.contentEditable = true;

        const date = new Date(task.created_at).toLocaleString();
        const metaSpan = document.createElement('span');
        metaSpan.className = 'small ms-2 text-white';
        metaSpan.textContent = `${date}`;

        const priorityBadge = document.createElement('span');
        priorityBadge.className = 'badge bg-' + getPriorityColor(task.priority) + ' priority-badge';
        priorityBadge.textContent = task.priority;

        const deleteBtn = document.createElement('button');
        deleteBtn.className = 'btn btn-sm btn-danger';
        deleteBtn.innerHTML = '🗑️';
        deleteBtn.onclick = () => {
          fetch('delete_task.php', {
            method: 'POST',
            body: new URLSearchParams({ id: task.id })
          }).then(() => {
            li.remove();
            notifyUser("Task Deleted", task.content);
          });
        };

        contentSpan.addEventListener('blur', () => {
          const updatedContent = contentSpan.textContent.trim();
          if (updatedContent !== task.content) {
            fetch('update_task.php', {
              method: 'POST',
              body: new URLSearchParams({ id: task.id, content: updatedContent })
            });
            notifyUser("Task Updated", updatedContent);
          }
        });

        const actions = document.createElement('div');
        actions.className = 'task-actions d-flex align-items-center';
        actions.appendChild(priorityBadge);
        actions.appendChild(metaSpan);
        actions.appendChild(deleteBtn);

        li.appendChild(contentSpan);
        li.appendChild(actions);

        taskList.appendChild(li);

        // Drag & Drop
        li.addEventListener('dragstart', e => e.dataTransfer.setData('text/plain', task.id));
        li.addEventListener('dragover', e => {
          e.preventDefault();
          li.classList.add('drag-over');
        });
        li.addEventListener('dragleave', () => li.classList.remove('drag-over'));
        li.addEventListener('drop', e => {
          e.preventDefault();
          const draggedId = e.dataTransfer.getData('text/plain');
          const draggedItem = document.querySelector(`[data-id="${draggedId}"]`);
          li.classList.remove('drag-over');
          if (draggedItem && draggedItem !== li) {
            taskList.insertBefore(draggedItem, li);
          }
        });
      }

      function getPriorityColor(priority) {
        switch (priority) {
          case 'High': return 'danger';
          case 'Medium': return 'warning';
          default: return 'secondary';
        }
      }

      function notifyUser(title, message) {
        if (Notification.permission === 'granted') {
          new Notification(title, { body: message });
        } else if (Notification.permission !== 'denied') {
          Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
              new Notification(title, { body: message });
            }
          });
        }
      }
    });
  </script>
</body>

</html>