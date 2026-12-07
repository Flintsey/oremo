OREMO - Developer Setup & Git Guide

Welcome to the OREMO codebase! Since we are using GitHub for collaboration, here is a quick, beginner-friendly guide on how to get the project running on your computer and how to safely make changes without breaking anyone else's code.

INITIAL SETUP (Do this once)

Install Required Software

VS Code (Download here: https://code.visualstudio.com/)

Laragon (Download here: https://laragon.org/) (Used for running PHP and MySQL)

Git (Download here: https://git-scm.com/) (Required for VS Code to talk to GitHub)

Clone the Repository

Open Laragon and click Start All.

Click the Root button in Laragon (this opens your C:\laragon\www folder).

Open VS Code.

Press Ctrl + Shift + P (Command Palette), type Git: Clone, and hit Enter.

Paste this repository link: [https://github.com/Flintsey/oremo](https://github.com/Flintsey/oremo)

Save it inside your C:\laragon\www folder.

Open the cloned folder in VS Code.

Setup the Database

Open Laragon and click Database (this opens HeidiSQL).

Connect and right-click on the left sidebar -> Create new -> Database. Name it exactly: oremo_db

Click on oremo_db, open the Query tab, and paste this SQL to create the tables:

CREATE TABLE admins (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL
);

CREATE TABLE memos (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
target_college VARCHAR(100) NOT NULL,
target_year VARCHAR(50) NOT NULL,
file_path VARCHAR(255) NULL,
date_uploaded TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Hit the Run (Play) button.

Test the App
Open your browser and go to: localhost/OREMO (or whatever you named the folder). You should see the dark mode OREMO site!

HOW TO WORK ON THE CODE (GIT WORKFLOW)

RULE 1: NEVER work directly on the main branch. If you push broken code to main, everyone's app breaks. Always create your own branch.

Step 1: Pull the latest code
Before you start working, make sure you have the latest version:

Open the Source Control tab in VS Code.

Click the "..." menu at the top right of that panel.

Click Pull (or click the little refresh arrow at the bottom left of VS Code).

Step 2: Create a new branch

Click on the branch name at the bottom left of VS Code (it probably says main).

Click "Create new branch".

Name it based on what you are doing (e.g., frontend-css, backend-upload, fix-search).

Step 3: Make your changes
Write your code, save your files.

Step 4: Commit your changes

Go to the Source Control tab.

You will see a list of files you changed.

Type a short message describing what you did (e.g., "Fixed mobile button alignment").

Click the Checkmark (Commit) button.

Step 5: Push your branch to GitHub

Click the blue "Publish Branch" button.

VS Code will upload your branch to GitHub.

Step 6: Create a Pull Request (PR)

Go to the GitHub repository in your browser.

You will see a yellow bar saying "Your branch had recent pushes" with a green "Compare & pull request" button. Click it.

Add a title and description of what you changed, and click "Create pull request".

Tell the Team Lead to review it. Once they approves, they will merge your code into main.

Step 7: Clean up
Once your code is merged, switch back to main in VS Code (bottom left corner), click Pull to get the latest code, and delete your old branch.

