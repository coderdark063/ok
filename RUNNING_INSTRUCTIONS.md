# Running Instructions for C2 Panel

## Overview
This document provides step-by-step instructions on how to run the C2 panel, including the backend PHP server and the frontend web panel.

---

## Prerequisites
- PHP 7.4+ installed with CLI and web server support (Apache, Nginx, or built-in PHP server).
- Composer (optional, if dependencies are used).
- Node.js and npm installed (for server components).
- GCC or MSVC installed for compiling loader components.

---

## Running the PHP Backend and Frontend Web Panel

### Option 1: Using PHP Built-in Server (for testing)
1. Navigate to the project root directory.
2. Run the following command to start the PHP built-in server:

```bash
php -S 0.0.0.0:8080
```

3. Open your browser and navigate to `http://localhost:8080/server/public/index.html` to access the web panel.

### Option 2: Using Apache or Nginx
- Configure your web server document root to point to the `server/public` directory.
- Ensure PHP is enabled and configured properly.
- Access the panel via your configured domain or IP.

---

## Notes
- The PHP backend scripts (e.g., `index.php`, `generate_config.php`, `compile_loader.php`, `parse_map.php`, `encrypt_bytecode.php`) should be accessible by the web server.
- Ensure file permissions allow the web server to read/write necessary files and execute compilation commands.

---

## Troubleshooting
- Check PHP error logs for any runtime errors.
- Verify that the PHP `exec` function is enabled and not disabled by `disable_functions` in `php.ini`.
- Ensure required build tools (gcc, make, msbuild) are installed and in PATH.

---

Next steps:

## Running Node.js Server Components

1. Navigate to the `server` directory:

```bash
cd server
```

2. Install dependencies:

```bash
npm install
```

3. Start the main Node.js server:

```bash
node server.js
```

4. (Optional) Start the DoH server:

```bash
node doh.js
```

5. Access the C2 panel frontend via the PHP server as described earlier. The Node.js server handles WebSocket and other backend communication.


- Build loader components as described later.

## Building and Running Loader Components

1. Navigate to the `loader` directory:

```bash
cd loader
```

2. Ensure you have a C compiler installed (GCC, Clang, or MSVC).

3. Generate or modify `config.h` as needed (can be done via the web panel).

4. Compile the loader source code:

- For GCC (Linux/macOS):

```bash
gcc -o loader.exe main.c anti.c crypto.c net.c proxy.c user.c MemoryModule.c parson.c -I. -Wall -O2
```

- For MSVC (Windows):

```powershell
cl /Fe:loader.exe main.c anti.c crypto.c net.c proxy.c user.c MemoryModule.c parson.c /I.
```

5. The compiled executable `loader.exe` will be created in the `loader` directory.

6. Use the web panel to trigger compilation and further processing if desired.

7. To run the loader, execute `loader.exe` on the target system.

---

Next steps:

## Running Additional Server Components (SOCKS5, Shell Servers)

### SOCKS5 Server

1. Navigate to the `server/serverS5` directory:

```bash
cd server/serverS5
```

2. Compile the SOCKS5 server (example using GCC):

```bash
gcc -o s5server s5.c
```

3. Run the SOCKS5 server:

```bash
./s5server
```

### Shell Server

1. Navigate to the `server/shell` directory:

```bash
cd server/shell
```

2. Compile the shell server and client:

- Using GCC:

```bash
gcc -o servershell servershell.c
```

```bash
gcc -o clientshell clientshell.c
```

3. Run the shell server:

```bash
./servershell
```

4. Run the shell client:

```bash
./clientshell
```

---

This completes the setup and running instructions for all components of the C2 panel project.
