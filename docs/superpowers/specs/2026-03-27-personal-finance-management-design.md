md# Design Spec: Personal Finance Management

**Date:** 2026-03-27
**Status:** Draft
**Topic:** Personal Finance Management Feature

## 1. Overview
A comprehensive personal finance management system within the application, allowing users to track income, expenses, budgets, and savings goals with optional bank synchronization.

## 2. Data Model

### `Account`
- `id`: primary key
- `user_id`: foreign key to `users`
- `name`: string (e.g., "Main Checking")
- `type`: enum (checking, savings, credit, cash)
- `provider`: string (nullable, e.g., "plaid")
- `provider_id`: string (nullable)
- `balance`: decimal (15, 2)
- `currency`: string (3 chars, default 'USD')
- `timestamps`

### `Category`
- `id`: primary key
- `user_id`: foreign key to `users` (nullable for system defaults)
- `parent_id`: foreign key to `categories` (nullable)
- `name`: string
- `type`: enum (income, expense)
- `icon`: string (nullable, Heroicon/Lucide name)
- `timestamps`

### `Transaction`
- `id`: primary key
- `user_id`: foreign key to `users`
- `account_id`: foreign key to `accounts`
- `category_id`: foreign key to `categories` (nullable)
- `amount`: decimal (15, 2)
- `description`: string
- `date`: date
- `is_pending`: boolean (default false)
- `provider_reference`: string (nullable, unique per account)
- `timestamps`

### `Budget`
- `id`: primary key
- `user_id`: foreign key to `users`
- `category_id`: foreign key to `categories`
- `amount`: decimal (15, 2)
- `period`: enum (monthly, yearly)
- `warn_at`: integer (percentage threshold, e.g., 80)
- `timestamps`

### `SavingGoal`
- `id`: primary key
- `user_id`: foreign key to `users`
- `name`: string
- `target_amount`: decimal (15, 2)
- `current_amount`: decimal (15, 2)
- `target_date`: date (nullable)
- `timestamps`

## 3. Architecture

### Provider-Agnostic Bank Sync
- **`App\Contracts\Finance\BankProviderInterface`**: Standard methods for fetching accounts and transactions.
- **`App\Services\Finance\BankProviderFactory`**: Resolves the correct adapter based on the account's `provider` field.
- **`App\Actions\Finance\SyncTransactionsAction`**: Orchestrates the sync process, deduplicates transactions using `provider_reference`, and updates account balances.

### Logic Layers
- **Actions**: `CreateTransactionAction`, `UpdateBudgetProgressAction`, `CheckBudgetThresholdsAction`.
- **Observers**: `TransactionObserver` to trigger budget checks and goal updates after a transaction is saved.

## 4. User Interface (Livewire & Flux UI)

### Dashboard (`Finance/Dashboard`)
- **Cards**: Total Balance, Monthly Spending vs. Income, Budget Health.
- **Charts**: Interactive spending by category (Pie/Doughnut) and monthly trends (Bar/Line) using Chart.js.
- **Recent Transactions**: Flux UI Table with filtering and sorting.

### Management Pages
- **Categories**: Hierarchical tree view for managing custom categories.
- **Budgets**: Visual progress bars showing spending vs. limit.
- **Goals**: Progress rings for savings targets.

## 5. Implementation Strategy
1.  **Phase 1: Database & Models**: Migrations, Models, Factories, and basic CRUD tests (Pest).
2.  **Phase 2: Core Logic**: Actions for manual transaction logging, hierarchical category logic, and budget/goal observers.
3.  **Phase 3: Bank Sync Infrastructure**: Interface, Factory, and a "Manual Import" adapter as a reference.
4.  **Phase 4: UI Development**: Dashboard components, Charts, and management forms using Flux UI.
5.  **Phase 5: Notifications**: Real-time budget alerts via Laravel Notifications.

## 6. Testing Plan
- **Unit Tests**: Category hierarchy logic, budget percentage calculations.
- **Feature Tests**: Syncing transactions, preventing duplicates, triggering budget alerts.
- **Browser Tests**: Interactive charts, drag-and-drop category management (if applicable).
