# Papaya

A lightweight, project-focused PHP MVC framework built from scratch.

Papaya is designed specifically for our application and aims to provide a clean, understandable, and maintainable foundation without unnecessary complexity.

---

# Vision

Papaya follows a simple philosophy:

* Build only what the project actually needs.
* Keep the architecture easy to understand.
* Prefer simplicity over excessive abstraction.
* Add features incrementally as requirements grow.

The framework is not intended to compete with large general-purpose frameworks. Instead, it serves as a tailored foundation for long-term application development.

---

# Core Principles

### Simplicity

Every component should be straightforward to understand and maintain.

### Performance

Avoid unnecessary layers and dependencies.

### Modularity

Each system should have a single responsibility and be easily extendable.

### Developer Experience

Provide a pleasant development workflow through clean architecture and helpful console tools.

---

# Architecture

Papaya follows a traditional MVC architecture.

## Request Lifecycle

Client Request

↓

Bootstrap

↓

Application Kernel

↓

Router

↓

Dependency Container

↓

Controller

↓

View / Database Layer

↓

Response

↓

Client

---

# Project Structure

## app/

Contains all application-specific code.

* Controllers
* Services
* Models
* Repositories
* Middleware
* Views

---

## core/

Contains the framework engine.

* Application
* HTTP Layer
* Routing
* Dependency Injection
* Configuration
* Environment Loader
* Database Layer
* Console
* View Engine

---

## config/

Application configuration files.

---

## database/

Database-related resources.

* Migrations

---

## routes/

Application route definitions.

---

## bootstrap/

Framework initialization.

---

## public/

Public entry point.

---

## storage/

Generated runtime files.

---

## tests/

Future automated test suite.

---

# Current Features

## Foundation

* Framework bootstrap
* Application kernel
* Request handling
* Response handling

---

## Routing

* Route registration
* Route dispatching
* Controller routing
* 404 handling

---

## Controllers

* MVC controller structure
* Automatic controller resolution
* Constructor dependency injection

---

## Views

* PHP-based view rendering
* Simple view helper
* Clean separation between logic and presentation

---

## Configuration

* Configuration management
* Environment variable loading
* Centralized application settings

---

## Database

* PDO connection manager
* Shared database connection
* Migration tracking
* Schema builder
* Lightweight query builder

---

## Console

Papaya includes a lightweight command-line interface for developer tasks.

Current tooling includes:

* Migration generation
* Controller generation
* Migration execution

---

# Database Layer

The database component currently provides the essential CRUD operations required for application development.

Supported operations:

* Retrieve records
* Retrieve a single record
* Insert data
* Update data
* Delete data

The goal is to remain lightweight without introducing the complexity of a full ORM.

---

# Current Framework Flow

Client Request

↓

Application

↓

Router

↓

Container

↓

Controller

↓

View / Database

↓

Response

---

# Command Line Tools

Papaya provides a dedicated console for development tasks.

Current capabilities include:

* Framework console
* Controller generation
* Migration generation
* Migration execution

Additional commands will be added as the project evolves.

---

# Current Development Status

## Completed

* Bootstrap System
* HTTP Layer
* Routing Engine
* Controller System
* Dependency Injection
* View Engine
* Configuration System
* Environment Loader
* Database Connection
* Console Application
* Migration Generator
* Migration Runner
* Schema Builder
* Query Builder (Basic CRUD)

---

# Next Milestone

## Validation Layer

The next phase of development focuses on request validation.

This will provide a simple and reusable mechanism for validating incoming data before it reaches the business logic layer.

It will become the foundation for:

* Authentication
* Registration
* Form Processing
* CRUD Operations

---

# Future Roadmap

The following components are planned as the project grows:

* Validation
* Session Management
* Authentication
* Middleware Pipeline
* Seeder System
* Model Layer
* Additional Console Commands
* Testing Infrastructure

New features will only be introduced when they provide practical value to the project.

---

# Design Philosophy

Papaya is intended to remain small enough that a developer can understand the entire framework without needing extensive documentation.

Rather than becoming a collection of abstractions, it should remain a clear and predictable foundation that serves the application it was built for.

---

# Status

Project: Papaya

Architecture: MVC

Development Stage: Active

Current Milestone:
Lightweight MVC framework with routing, controllers, dependency injection, views, configuration management, database abstraction, migrations, console tooling, and basic CRUD capabilities.

Next Focus:
Validation and application-level features.
