# Papaya Framework

## Overview

Papaya is a lightweight, project-specific PHP MVC framework designed specifically for our application.

The goal is not to build a general-purpose framework for public use, but to create a clean, maintainable, and high-performance foundation tailored to our project's needs.

Papaya emphasizes simplicity, clarity, and long-term maintainability while avoiding unnecessary complexity and external dependencies.

---

# Core Principles

### Simplicity First

Every component should be easy to understand, debug, and extend.

### Performance Focused

Only include features that provide real value to the project.

### Maintainable Architecture

Keep responsibilities clearly separated and organized.

### Modern PHP

Follow modern PHP practices and standards wherever practical.

### Project-Oriented Design

Build exactly what the project needs instead of solving every possible use case.

---

# Architecture

Papaya follows an MVC-based architecture.

### Request Lifecycle

Client Request

↓

Application Kernel

↓

Routing

↓

Middleware

↓

Controller

↓

Service Layer

↓

Data Layer

↓

Response

↓

Client

---

# Project Structure

### App

Contains all business logic and application-specific code.

* Controllers
* Services
* Repositories
* Models
* Middleware
* Views

### Core

Contains the framework engine itself.

* Application Kernel
* HTTP Layer
* Routing
* Dependency Injection
* Middleware Pipeline
* Exception Handling

### Database

Contains database-related resources.

* Migrations
* Seeders

### Routes

Application route definitions.

### Config

Application configuration files.

### Storage

Logs, cache, uploads, and generated files.

### Tests

Automated test suite.

### Public

Public entry point and web-accessible assets.

---

# Current Progress

## Completed

### Foundation

The framework bootstrap process has been established.

### HTTP Layer

Basic request and response handling is operational.

### Routing

Route registration, dispatching, and not-found handling are functional.

---

# Current Framework Flow

Client Request

↓

Bootstrap

↓

Application

↓

Router

↓

Response

---

# Development Roadmap

## Phase 4

Controllers

Introduce controller-based request handling and MVC flow.

---

## Phase 5

Dependency Injection

Build the service container and automatic dependency resolution.

---

## Phase 6

Views

Introduce the view layer and template rendering.

---

## Phase 7

Middleware

Add request filtering, authentication checks, and processing pipelines.

---

## Phase 8

Database Layer

Build the database abstraction and query system.

---

## Phase 9

Authentication

Implement session-based authentication and user management.

---

## Phase 10

Validation

Add request validation and error handling.

---

## Phase 11

Console Tools

Create project management and code generation commands.

---

## Phase 12

Testing Infrastructure

Establish automated testing using Pest.

---

# Long-Term Goals

Papaya aims to provide:

* Clean MVC Architecture
* Flexible Routing
* Dependency Injection
* Middleware Support
* View Rendering
* Database Abstraction
* Authentication
* Validation
* Console Tooling
* Automated Testing

while remaining lightweight, understandable, and tailored specifically for the project's requirements.

---

# Status

Current Version: Early Development

Completed Milestones:

* Foundation
* HTTP Layer
* Routing

Next Milestone:

* Controllers and MVC Request Flow
