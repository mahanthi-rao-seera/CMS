# GitHub — Two Account Setup

This machine is configured to switch between two GitHub accounts using **SSH**.

| Account | Email | SSH host alias |
|---------|-------|----------------|
| Account 1 | `mahanthiraos@gmail.com` | `github-mahanthiraos` |
| Account 2 | `mahi625sankar@gmail.com` | `github-mahi625sankar` |

**This CMS project** uses `mahi625sankar@gmail.com` (set in local git config).

---

## One-time: Add SSH keys to GitHub

### Account 1 — mahanthiraos@gmail.com

1. Sign in to GitHub as **mahanthiraos@gmail.com**
2. Go to **Settings** → **SSH and GPG keys** → **New SSH key**
3. Title: `Windows PC - mahanthiraos`
4. Paste this public key:

```
ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAILnpx+0eUXBHNA2rtThd4FIMUoDLdmHpfOUlE4rGRSrs mahanthiraos@gmail.com
```

Run in PowerShell to copy to clipboard:

```powershell
Get-Content $env:USERPROFILE\.ssh\id_ed25519_mahanthiraos.pub | Set-Clipboard
```

### Account 2 — mahi625sankar@gmail.com

1. Sign in to GitHub as **mahi625sankar@gmail.com**
2. **Settings** → **SSH and GPG keys** → **New SSH key**
3. Title: `Windows PC - mahi625sankar`
4. Paste this public key:

```
ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAINFr3jngzxel1z3JBsU3YWHt1DU9QL9Cz5sBU83ORhVb mahi625sankar@gmail.com
```

---

## Test connections

After adding keys to GitHub:

```powershell
ssh -T git@github-mahanthiraos
ssh -T git@github-mahi625sankar
```

Each command should greet the correct GitHub username.

---

## Connect a repository to the right account

Use the SSH host alias in the remote URL — **not** `github.com` directly.

### For mahanthiraos projects

```powershell
cd c:\path\to\project
git config user.email "mahanthiraos@gmail.com"
git config user.name "Mahanthi Rao"
git remote add origin git@github-mahanthiraos:GITHUB_USERNAME/REPO_NAME.git
```

### For mahi625sankar projects (this CMS)

```powershell
cd c:\xampp8\htdocs\Demo\project
git config user.email "mahi625sankar@gmail.com"
git config user.name "Mahanthi Rao"
git remote add origin git@github-mahi625sankar:GITHUB_USERNAME/REPO_NAME.git
```

Replace `GITHUB_USERNAME` and `REPO_NAME` with your values.

To change an existing remote:

```powershell
git remote set-url origin git@github-mahi625sankar:GITHUB_USERNAME/REPO_NAME.git
```

---

## Switching accounts

You do **not** need to log out. Each project folder has its own:

- `git config user.email`
- `git remote` URL with the correct SSH host alias

Open the project for the account you want — Git uses the right key automatically.

---

## SSH config location

File: `C:\Users\ayank\.ssh\config`

```ssh-config
Host github-mahanthiraos
  HostName github.com
  User git
  IdentityFile ~/.ssh/id_ed25519_mahanthiraos
  IdentitiesOnly yes

Host github-mahi625sankar
  HostName github.com
  User git
  IdentityFile ~/.ssh/id_ed25519_mahi625sankar
  IdentitiesOnly yes
```

---

## HTTPS fallback (if needed)

If you use HTTPS instead of SSH, clear cached credentials when switching:

1. **Credential Manager** → remove `git:https://github.com`
2. Or: `git credential-manager erase` then enter `protocol=https`, `host=github.com`, blank line

SSH is recommended — no credential switching required.
