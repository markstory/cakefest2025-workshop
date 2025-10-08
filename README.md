# CakeFest 2025 workshop

This repository contains the code used for my cakefest 2025 session.

The following branches contain different parts of the session:

- `bake-result-1` Initial schema and bake results.
- `sluggable-behavior-bake` Started adding integration with bake and templates.
- `modal-window-color-input`. Adding improved modal window, and custom input for
  color fields and enums.
- `master` streaming responses and SSE.

## Installation

1. Clone this repository
2. Run `composer install`
3. Run `bin/cake devserver`, `bin/cake demo` or `bin/cake repl`

## Running a development server

You can run both a PHP development server, and tailwind with on-demand rebuilds using:

```bash
bin/cake devserver
```

Then visit `http://localhost:8765` to see the welcome page. If you already have
a webserver that supports PHP, you can run the tailwind compiler on its own
with:

```bash
npm run dev
```

## Building for production

To build CSS assets for production, use:

```bash
npm run build
```

## Configuration

Read and edit the environment specific `config/app_local.php` and set up the
`'Datasources'` and any other configuration relevant for your application.
Other environment agnostic settings can be changed in `config/app.php`.
