# Local Agent Guidelines

## Environment Context
- **OS:** Windows 11
- **Shell:** PowerShell 7 (pwsh)
- **Terminal:** Windows Terminal
- **when commiting :** never ever add Co-Authored-By: Claude ...etc

## Usage Commands
- **Dev:** `npm run dev`
- **Build:** `npm run build`
- **Test:** `composer test`
- **Lint:** `composer lint`
- **Database:** `php artisan migrate`
- **Clear Cache:** `php artisan optimize:clear`

## PowerShell 7 Guidelines
- **Variables:** Use `$Variable = "value"` for local variables and `$env:VAR_NAME = "value"` for environment variables.
- **Paths:** Always prefer backslashes `\` for local paths (e.g., `.\app\Models\User.php`).
- **Command Chaining:** Use `;` or `&&` for sequential commands.
- **Native Cmdlets:** Prefer native Cmdlets (e.g., `Get-ChildItem`, `New-Item`, `Remove-Item`, `Copy-Item`).
- **Strings:** Use double quotes `"` for strings requiring variable interpolation.
- **Redirection:** Use `out-file` or standard operators `>`.
- **Avoid Linux Commands:** Do not use `export`, `sudo`, `apt-get`, `grep` (use `Select-String`), or `man`.
- **Command Execution:** Use `pwsh -c` to execute commands if needed from external contexts (e.g., `pwsh -c "php artisan migrate"`).

## Frontend & UI
- ### Dashboard
  - **Dashboard Template:** Keenthemes Metronic 8
  - **CSS Framework:** Bootstrap 5 (as used by Metronic)
  - **UI Components:** Follow Metronic 8 design patterns and components.
- ### Front-end / Website
    - **Tailwindcss:** (TAILWINDCSS) - v4

- ### Global (Dashboard / Website)
    - **use:** Alpine.js / Livewire4 SFC (Single File Component)
    - **always:** Try to add Animations , Support both light-dark modes when generate components or Pages


## Api
- **Documentation:** Always Document Api end-point using Swagger annotations and if not exists install it 
- **Responses:** Always Create JsonCollection that '$collects = JsonResource'  and extends BaseCollection and use "mmae/apiresponse" package to return the response and if not exists install it
- 

## Livewire Development
- **Version:** Livewire v4
- **Component Style:** Single File Component (SFC) style.

## Backend Architecture
- **Structure:** Action-based architecture (logic encapsulated in Action classes).
- **Data Handling:** Use `spatie/laravel-data` for Data Transfer Objects (DTOs).
- **Base Class:** All new actions MUST extend `App\Actions\Contracts\Action`.
- **Pattern:** Actions should receive DTOs and MUST return an `App\Actions\ActionResult` instance.

## Development Workflow
- **Mandatory First Step:** Before writing any code, check if there are any available **Skills** (e.g., `laravel-best-practices`, `livewire-development`, `pest-testing`, etc.) that can be activated for the task.
- **SOLID:** Always adhere to SOLID principles.
- **Architecture:** Adhere to the Action + DTO pattern, ensuring all actions extend `App\Actions\Contracts\Action` and return `App\Actions\ActionResult`.
- **Shell:** Always use PowerShell 7 syntax for commands.
- **Livewire:** Ensure components use the SFC style as requested.
- **Code Quality:** Write clean, maintainable, and well-documented code following Laravel best practices.
