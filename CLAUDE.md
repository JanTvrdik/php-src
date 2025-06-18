# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Build System

The PHP source uses an autotools-based build system:

```bash
# Generate configure script (required for Git checkout)
./buildconf

# Configure build (development with debug)
./configure --enable-debug

# Build PHP with parallel jobs
make -j4

# Install
make install
```

**Dependencies**: autoconf, bison, re2c, libxml2, libsqlite3
- Ubuntu: `sudo apt install -y pkg-config build-essential autoconf bison re2c libxml2-dev libsqlite3-dev`
- Fedora: `sudo dnf install re2c bison autoconf make libtool ccache libxml2-devel sqlite-devel`

## Testing

PHP uses `.phpt` test files with the `run-tests.php` runner:

```bash
# Run all tests
make test

# Run tests with parallel execution
make TEST_PHP_ARGS=-j4 test

# Run specific test
php run-tests.php path/to/test.phpt

# Run tests from specific directory
php run-tests.php ext/json/tests/
```

Tests are located in `tests/` directories within each component (core tests in `/tests/`, extension tests in `/ext/*/tests/`).

## Code Quality Tools

Quality tools are in `scripts/dev/`:
- `check_parameters.php` - Validates parameter parsing
- `tidy.php` - Code formatting tool
- `search_underscores.php` - Coding standard checker

## Architecture Overview

The PHP engine has a layered architecture:

1. **Zend Engine** (`Zend/`) - Core execution engine containing:
   - Lexer/Parser (`zend_language_*`)
   - AST Builder and Compiler (`zend_compile.*`)
   - Virtual Machine (`zend_vm_*`)
   - Memory Management (`zend_alloc.*`)
   - Object System (`zend_objects*`)

2. **Main Layer** (`main/`) - SAPI interface and core functions
3. **Extensions** (`ext/`) - 73+ core extensions providing standard library
4. **SAPI Layer** (`sapi/`) - Server/environment interfaces (cli, fpm, apache2handler, etc.)
5. **TSRM** (`TSRM/`) - Thread safety mechanisms

## Key Development Information

- **Branching**: Active branches are master (8.5-dev), PHP-8.4, PHP-8.3, PHP-8.2, PHP-8.1
- **Memory**: Use `emalloc()`/`efree()` instead of `malloc()`/`free()`
- **Code Style**: K&R style, `/* */` comments only (no `//`)
- **Testing**: All changes require `.phpt` test coverage
- **Extensions**: Each has its own `config.m4` for build configuration

## Common File Patterns

- `*.phpt` - Test files
- `config.m4` - Extension build configuration
- `php_*.h` - Public header files
- `zend_*.c/h` - Zend engine components
- `ext/*/tests/` - Extension test suites
