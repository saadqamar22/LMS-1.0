# Step-by-Step Guide: Adding Project to GitHub

This guide will walk you through the process of adding your Learning Management System project to GitHub.

## Prerequisites
- A GitHub account (create one at [github.com](https://github.com) if you don't have one)
- Git installed on your computer (download from [git-scm.com](https://git-scm.com/downloads) if needed)

## Step 1: Create a New Repository on GitHub

1. **Log in to GitHub** and go to your dashboard
2. **Click the "+" icon** in the top right corner
3. **Select "New repository"** from the dropdown menu
4. **Fill in the repository details:**
   - **Repository name**: `student-management-system` (or your preferred name)
   - **Description**: "A Learning Management System built with PHP, MySQL, Bootstrap, and Tailwind CSS"
   - **Visibility**: Choose Public (for open source) or Private (for personal projects)
   - **DO NOT** initialize with README, .gitignore, or license (we already have these)
5. **Click "Create repository"**

## Step 2: Initialize Git in Your Project (if not already done)

1. **Open Terminal/Command Prompt** and navigate to your project directory:
   ```bash
   cd "/Users/saadqamar/Desktop/FASTProjectSDA22k4215 2/code/student-management-system-main"
   ```

2. **Check if Git is already initialized:**
   ```bash
   git status
   ```
   - If you see "fatal: not a git repository", proceed to step 3
   - If you see file listings, Git is already initialized, skip to Step 4

3. **Initialize Git repository:**
   ```bash
   git init
   ```

## Step 3: Create a .gitignore File

Create a `.gitignore` file to exclude sensitive files and unnecessary files from version control:

1. **Create the .gitignore file** in your project root:
   ```bash
   touch .gitignore
   ```

2. **Add the following content to .gitignore:**
   ```
   # Database credentials (if you create a separate config file)
   config.php
   db_config.php
   
   # Sensitive data
   values.txt
   *.log
   
   # OS files
   .DS_Store
   Thumbs.db
   .idea/
   .vscode/
   
   # Temporary files
   *.tmp
   *.bak
   *~
   ```

## Step 4: Add All Files to Git

1. **Add all files to staging:**
   ```bash
   git add .
   ```

2. **Verify what will be committed:**
   ```bash
   git status
   ```

## Step 5: Make Your First Commit

1. **Commit the files:**
   ```bash
   git commit -m "Initial commit: Learning Management System with student and teacher roles"
   ```

   Or use a more descriptive message:
   ```bash
   git commit -m "Initial commit: Complete LMS with course management, attendance tracking, marks management, and role-based access control"
   ```

## Step 6: Connect to GitHub Repository

1. **Add the remote repository** (replace `YOUR_USERNAME` with your GitHub username):
   ```bash
   git remote add origin https://github.com/YOUR_USERNAME/student-management-system.git
   ```

   **OR if you prefer SSH** (requires SSH key setup):
   ```bash
   git remote add origin git@github.com:YOUR_USERNAME/student-management-system.git
   ```

2. **Verify the remote was added:**
   ```bash
   git remote -v
   ```

## Step 7: Push to GitHub

1. **Rename your branch to main** (if needed):
   ```bash
   git branch -M main
   ```

2. **Push your code to GitHub:**
   ```bash
   git push -u origin main
   ```

3. **Enter your credentials** when prompted:
   - **Username**: Your GitHub username
   - **Password**: Your GitHub Personal Access Token (not your account password)
     - If you don't have a token, see "Creating a Personal Access Token" below

## Step 8: Verify on GitHub

1. **Refresh your GitHub repository page**
2. **You should see all your files** uploaded
3. **The README.md should display** with all the formatted content

---

## Creating a Personal Access Token (if needed)

If Git asks for a password and your account password doesn't work:

1. **Go to GitHub** → Click your profile picture → **Settings**
2. **Scroll down** to **Developer settings** (left sidebar)
3. **Click "Personal access tokens"** → **"Tokens (classic)"**
4. **Click "Generate new token"** → **"Generate new token (classic)"**
5. **Configure the token:**
   - **Note**: "Git operations"
   - **Expiration**: Choose your preference (90 days, 1 year, or no expiration)
   - **Scopes**: Check `repo` (full control of private repositories)
6. **Click "Generate token"**
7. **Copy the token immediately** (you won't see it again!)
8. **Use this token as your password** when Git prompts you

---

## Troubleshooting

### Issue: "fatal: remote origin already exists"
**Solution:**
```bash
git remote remove origin
git remote add origin https://github.com/YOUR_USERNAME/student-management-system.git
```

### Issue: "error: failed to push some refs"
**Solution:**
```bash
git pull origin main --allow-unrelated-histories
# Resolve any conflicts if they occur
git push -u origin main
```

### Issue: Authentication failed
**Solution:**
- Make sure you're using a Personal Access Token, not your GitHub password
- For HTTPS, consider using GitHub CLI or credential helper

### Issue: Large file upload fails
**Solution:**
- Check if you're trying to upload large files (databases, videos, etc.)
- Add them to `.gitignore` if they shouldn't be in the repository

---

## Next Steps After Uploading

1. **Update repository settings:**
   - Add topics/tags: `php`, `mysql`, `lms`, `student-management`, `bootstrap`, `tailwindcss`
   - Add a description
   - Choose a license (if you want)

2. **Create a release** (optional):
   - Go to "Releases" → "Create a new release"
   - Tag version: `v1.0.0`
   - Release title: "Initial Release"
   - Add release notes

3. **Set up GitHub Pages** (optional, for documentation):
   - Go to Settings → Pages
   - Select source branch (usually `main`)
   - Save

4. **Share your repository:**
   - Copy the repository URL
   - Share with collaborators or add to your portfolio

---

## Future Updates

When you make changes to your project:

1. **Check status:**
   ```bash
   git status
   ```

2. **Add changed files:**
   ```bash
   git add .
   # Or add specific files: git add filename.php
   ```

3. **Commit changes:**
   ```bash
   git commit -m "Description of your changes"
   ```

4. **Push to GitHub:**
   ```bash
   git push
   ```

---

## Quick Reference Commands

```bash
# Check status
git status

# Add all files
git add .

# Commit changes
git commit -m "Your commit message"

# Push to GitHub
git push

# Pull latest changes
git pull

# View commit history
git log

# View remote repositories
git remote -v
```

---

**Congratulations!** Your Learning Management System is now on GitHub! 🎉

