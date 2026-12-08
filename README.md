# Laravel Task Manager

A simple task management application built with **Laravel 13**.
The application allows user to manage projects and tasks, assign task to projects and reorder the tasks using drag and drop priority management.

## Overview

The project was built as a Laravel backend assignment and focus on :

- Larvel application structure and best practices
- RESTFul resource controllers
- Form Request validations
- Eloquent Relationships
- Service-layer business logic
- Database transactions
- Drag and drop task ordering
- Automated feature testing

## Features

### Project Management

- Project listing
- Create projects
- Edit projects
- Delete projects
- Request validations

### Task Management

- Task listing with project filtering
- Create tasks and assign it to a project
- Edit tasks
- Delete tasks

### Task Priority Management

- Tasks are assigned a numeric priority within each project
- The highest priority task is displayed at the top #1, #2, ..
- New task created with the next available priority
- Tasks can be reordered using drag and drop
- Reordering automatically updates task priorities
- Deleting a task, remaining tasks' priorities to be normalized
- Moving a task to another project assign it with the next available priority in the new project
- The task's previous project is normalized after the move

## User Interface

- Responsive UI built with Tailwind CSS
- Project and task navigation
- Project filtering
- Drag and drop reordering using SortableJS
- User-friendly home page

## Tech stacks & Requirements

- PHP >= 8.3
- Laravel 13
- Composer
- MySQL

## Installation

- Clone the repository: 
```bash
    git clone https://github.com/who-is-like-god/task-manager
```
- Navigate to the project directory: cd task-manager
- Install PHP dependencies: 
```bash
    composer install
```
- Copy the environment file: cp .env.example .env
- Generate the application key:

```bash
    php artisn key:generate
```

## Environment Configuration

    Configure your database connection in the .env file.
    Example:
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=YOUR_DATABASE
    DB_USERNAME=YOUR_USERNAME
    DB_PASSWORD=YOUR_PASSWORD

    Update the database credentials according to your local environment.

## Database Setup

Create the databse configured in your .env file , and then run the migrations: 

```bash
    php artisan migrate
```
    
    To start with fresh database data: 

```bash
    php artisan migrate:fresh
``` 

## Running the Application

Start the laravel development server: 

```bash
    php artisan serve
```

The application will be run at: http://127.0.0.1:8000/

The home page provides navigation to the Project and Task management sections.

## Running Tests

Run the complete automated tests: php artisan test

- To run a specific feature test: 

```bash
    php artisan test --filter=ProjectTest
    php artisan test --filter=TaskTest
```

The feature tests cover the main Project and Task management functionality, including task priority order.

## Task Priority & Reordering

**Task priority is managed for each project.**

    For example:

    Project A

    #1 - Task One
    #2 - Task Two
    #3 - Task Three

**When a task is dragged from position #3 to #1, the priorities are automatically updated.**

    #1 - Task Three
    #2 - Task One
    #3 - Task Two

**The reordering operation is performed within a database transaction to ensure that the priority updates are applied consistently.**

### Deleting a Task

**When a task is deleted, the remaining tasks in the same projects are normalized.**

    For example:

**Before:**

    #1 - Task One
    #2 - Task Two
    #3 - Task Three

**Delete Task Two**

**After:**

    #1 - Task One
    #2 - Task Three

### Moving a Task Between Projects

**When a task is moved to one project to another:**

- The task is assigned to the new project with the next available priority in the new project.
- The old project's task priorities are normalized. 

    Example:

    Project A

    #1 - Task One
    #2 - Task Two
    #3 - Task Three

Move Task Two to Project B

    Project A

    #1 - Task One
    #2 - Task Three

The **TaskPriorityService** contains the task priority business logic :

- Calculating the next priority
- Normalizing task priorities
- Reordering tasks

## Deployment

For production deployment, configure the application's environment variables and database connection, then run: 

    ```bash
        composer install --no-dev --optimize-autoloader
    ```

Set the application's environment: 
**APP_ENV=production**
**APP_DEBUG=false**

Generate or configure the application key:

```bash
    php artisn key:generate
```

Run database migrations:

```bash
    php artisan migrate --force
```

Optimize the laravel application

```bash
    php artisan optimize
```

Configure the web server to point to Laravel's **public** directory.

### Notes

This application uses SortableJS for drag and drop task reordering.
Task reordering is only enabled when a specific project is selected from the project filter. This ensure tasks are reordered within the scope of the single project.



