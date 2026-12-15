# OREMO - Developer Setup & Git Guide

Welcome to the OREMO codebase! Since we are using GitHub for collaboration, here is a quick, beginner-friendly guide on how to get the project running on your computer and how to safely make changes without breaking anyone else's code.

---

## INITIAL SETUP (Do this once)

### 1. Install Required Software
*   **VS Code:** [Download here](https://code.visualstudio.com/)
*   **Laragon:** [Download here](https://laragon.org/) (Used for running PHP and MySQL)
*   **Git:** [Download here](https://git-scm.com/) (Required for VS Code to talk to GitHub)

### 2. Clone the Repository
1. Open Laragon and click **Start All**.
2. Click the **Root** button in Laragon (this opens your `C:\laragon\www` folder).
3. Open VS Code.
4. Press `Ctrl + Shift + P` (Command Palette), type **`Git: Clone`**, and hit Enter.
5. Paste this repository link: `https://github.com/Flintsey/oremo`
6. Save it inside your `C:\laragon\www` folder.
7. Open the cloned folder in VS Code.

### 3. Setup the Database
1. Open Laragon and click **Database** (this opens HeidiSQL).
2. Connect and **right-click** on the left sidebar -> **Create new** -> **Database**. Name it exactly: **`oremo_db`**
3. Click on `oremo_db`, open the **Query** tab, and paste this SQL to create the tables:

```sql
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE memos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    target_college VARCHAR(100) NOT NULL,
    target_year VARCHAR(50) NOT NULL,
    file_path VARCHAR(255) NULL,
    admin_id INT NULL,
    effect_type ENUM('dated', 'indefinite', 'none') NOT NULL DEFAULT 'indefinite',
    effect_start DATETIME NULL,
    effect_end DATETIME NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    date_uploaded TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_admin
        FOREIGN KEY (admin_id) 
        REFERENCES admins(id) 
        ON DELETE SET NULL
);
```

4. Hit the **Run (Play)** button.
> **Note for existing databases:** If you already created the `memos` table before the relationship update, run this SQL instead:

```sql
ALTER TABLE memos ADD COLUMN admin_id INT NULL;
ALTER TABLE memos ADD CONSTRAINT fk_admin
FOREIGN KEY (admin_id) REFERENCES admins(id)
ON DELETE SET NULL;
```

If your existing `memos` table already has `admin_id` but does not have the effect fields, run this migration once to add memo effect dates and the active toggle:

```sql
ALTER TABLE memos
    ADD COLUMN effect_type ENUM('dated', 'indefinite', 'none') NOT NULL DEFAULT 'indefinite',
    ADD COLUMN effect_start DATETIME NULL,
    ADD COLUMN effect_end DATETIME NULL,
    ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1;
```

Indefinite memos stay in effect while active. Dated memos are in effect from their start through their end, inclusive. `None` memos remain visible but never affect the student status banner or card outline. Use the admin dashboard to deactivate an indefinite memo without deleting it.

If you already applied the earlier effect-fields migration with only `dated` and `indefinite`, run this once to add the `none` option:

```sql
ALTER TABLE memos
    MODIFY COLUMN effect_type ENUM('dated', 'indefinite', 'none') NOT NULL DEFAULT 'indefinite';
```

If your existing `memos` table does not have the description field, add it with:

```sql
ALTER TABLE memos ADD COLUMN description TEXT NULL;
```

 ### 4. Test the App
Open your browser and go to: **`localhost/OREMO`** (or whatever you named the folder). You should see the dark mode OREMO site!

---

## HOW TO WORK ON THE CODE (GIT WORKFLOW)

**⚠️ RULE #1:** NEVER work directly on the `main` branch. If you push broken code to `main`, everyone's app breaks. Always create your own branch.

### Step 1: Pull the latest code
Before you start working, make sure you have the latest version:
*   Open the **Source Control** tab in VS Code.
*   Click the **"..."** menu at the top right of that panel.
*   Click **Pull** (or click the little refresh arrow at the bottom left of VS Code).

### Step 2: Create a new branch
*   Click on the branch name at the bottom left of VS Code (it probably says `main`).
*   Click **"Create new branch"**.
*   Name it based on what you are doing (e.g., `frontend-css`, `backend-upload`, `fix-search`).

### Step 3: Make your changes
Write your code, save your files.

### Step 4: Commit your changes
*   Go to the **Source Control** tab.
*   You will see a list of files you changed.
*   Type a short message describing what you did (e.g., "Fixed mobile button alignment").
*   Click the **Checkmark (Commit)** button.

### Step 5: Push your branch to GitHub
*   Click the blue **"Publish Branch"** button.
*   VS Code will upload your branch to GitHub.

### Step 6: Create a Pull Request (PR)
*   Go to the GitHub repository in your browser.
*   You will see a yellow bar saying "Your branch had recent pushes" with a green **"Compare & pull request"** button. Click it.
*   Add a title and description of what you changed, and click **"Create pull request"**.
*   **Tell the Team Lead to review it.** Once they approve, they will merge your code into `main`.

### Step 7: Clean up
*   Once your code is merged, switch back to `main` in VS Code (bottom left corner).
*   Click **Pull** to get the latest code.
*   Delete your old branch.