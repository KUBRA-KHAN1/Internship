
let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

let taskInput = document.querySelector("#taskInput");

let addBtn = document.querySelector("#addBtn");

let taskList = document.querySelector("#taskList");


function saveTasks() {

    localStorage.setItem("tasks", JSON.stringify(tasks));

}


function addTask() {

    let taskText = taskInput.value.trim();

    if (taskText === "") {
        return;
    }

    let newTask = {
        text: taskText,
        done: false
    };

    tasks.push(newTask);

    saveTasks();

    taskInput.value = "";

    render();

}


function render() {

    taskList.innerHTML = "";

    tasks.forEach(function(task, index) {

        let li = document.createElement("li");

        let checkbox = document.createElement("input");

        checkbox.type = "checkbox";

        checkbox.checked = task.done;

        checkbox.addEventListener("change", function() {

            task.done = checkbox.checked;

            saveTasks();

            render();

        });


        let span = document.createElement("span");

        span.textContent = task.text;

        if (task.done === true) {

            span.classList.add("completed");

        }


        let deleteBtn = document.createElement("button");

        deleteBtn.textContent = "Delete";

        deleteBtn.addEventListener("click", function() {

            tasks.splice(index, 1);

            saveTasks();

            render();

        });


        li.appendChild(checkbox);

        li.appendChild(span);

        li.appendChild(deleteBtn);

        taskList.appendChild(li);

    });

}


addBtn.addEventListener("click", addTask);


render();
