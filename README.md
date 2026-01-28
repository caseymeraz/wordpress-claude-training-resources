# WordPress + Claude Code Training Resources

Training materials and example files for learning WordPress development with Claude Code (Anthropic's autonomous AI coding assistant).

## 📚 What's Included

This repository contains:

- **Exercise Files** - Hands-on WordPress code with intentional bugs for debugging practice (Week 3)
- **Configuration Templates** - PHPCS, Composer, pre-deployment scripts, and more
- **Boilerplate Code** - Plugin and theme starter templates following WordPress best practices
- **Claude Context Files** - CLAUDE.md and hooks.json templates for optimal AI assistance

## 🚀 Quick Start

### 1. Fork This Repository

Click the "Fork" button above to create your own copy of this repository.

### 2. Clone Your Fork

```bash
git clone https://github.com/YOUR-USERNAME/wordpress-claude-training-resources.git
cd wordpress-claude-training-resources
```

### 3. Set Up Your WordPress Project

**For Week 1-2 (Getting Started):**
```bash
# Copy CLAUDE.md template to your WordPress project
cp .claude/CLAUDE_MD_TEMPLATE.md /path/to/your-wordpress-project/.claude/CLAUDE.md

# Edit it with your project details
nano /path/to/your-wordpress-project/.claude/CLAUDE.md
```

**For Week 3 (Debugging Practice):**
```bash
# Copy exercise files to your test WordPress installation
cp -r exercises/week-3/* /path/to/wordpress/wp-content/themes/your-theme/
```

**For Week 4 (Automation):**
```bash
# Install PHPCS and WordPress Coding Standards
cp templates/composer.json /path/to/your-wordpress-project/
cd /path/to/your-wordpress-project
composer install

# Copy PHPCS configuration
cp /path/to/wordpress-claude-training-resources/templates/phpcs.xml .

# Set up hooks for automated checks
cp /path/to/wordpress-claude-training-resources/.claude/HOOKS_CONFIG_TEMPLATE.json ~/.claude/hooks.json
```

**For Week 6 (Pre-Deployment):**
```bash
# Copy pre-deployment script
cp templates/pre-deploy.sh /path/to/your-wordpress-project/
chmod +x pre-deploy.sh

# Run before deployment
./pre-deploy.sh
```

## 📁 Repository Structure

```
wordpress-claude-training-resources/
├── .claude/
│   ├── CLAUDE_MD_TEMPLATE.md          # Context file for Claude Code
│   └── HOOKS_CONFIG_TEMPLATE.json     # Automated hooks configuration
│
├── exercises/
│   └── week-3/                        # Debugging practice files
│       ├── exercise-1-fatal-error/    # Missing ACF check
│       ├── exercise-2-legacy-code/    # 8 anti-patterns to fix
│       └── exercise-3-security-audit/ # Security vulnerabilities
│
├── templates/
│   ├── .gitignore                     # WordPress .gitignore
│   ├── phpcs.xml                      # PHPCS configuration
│   ├── composer.json                  # PHP dependencies
│   └── pre-deploy.sh                  # Pre-deployment validation
│
├── boilerplate/
│   ├── plugin/                        # Plugin starter template
│   └── theme/                         # Theme starter template
│
└── reference/
    └── quick-reference.md             # Quick reference guide
```

## 🎯 Week-by-Week Guide

### Week 1: Foundation
**Goal:** Install Claude Code and create your first CLAUDE.md file

1. Install Claude Code: `curl https://code.claude.com/install.sh | bash`
2. Copy `.claude/CLAUDE_MD_TEMPLATE.md` to your project as `.claude/CLAUDE.md`
3. Customize it with your WordPress setup details

### Week 2: WordPress Patterns
**Goal:** Build ACF field groups and Gutenberg blocks

- Use Claude to create ACF field groups
- Build a simple dynamic Gutenberg block
- Install WordPress Skills package: `/plugin marketplace add elvismdev/claude-wordpress-skills`

### Week 3: Debugging & Legacy Code
**Goal:** Debug real WordPress errors and refactor legacy code

**Exercise 1:** Fix fatal error in `exercises/week-3/exercise-1-fatal-error/hero.php`
- Missing ACF check causes: `Call to undefined function get_field()`

**Exercise 2:** Refactor `exercises/week-3/exercise-2-legacy-code/blog-grid.php`
- 8 anti-patterns including `query_posts()`, unsanitized input, missing escaping

**Exercise 3:** Security audit of `exercises/week-3/exercise-3-security-audit/admin-settings.php`
- Missing nonces, SQL injection, XSS vulnerabilities

### Week 4: Automation & Quality
**Goal:** Set up automated quality checks

1. Install PHPCS: `composer install`
2. Copy `templates/phpcs.xml` to your project
3. Configure hooks: `cp .claude/HOOKS_CONFIG_TEMPLATE.json ~/.claude/hooks.json`
4. Run PHPCS before every commit

### Week 5: Advanced Features
**Goal:** Build complex features autonomously

- Build AJAX contact forms
- Create ACF Flexible Content page builders
- Implement custom REST API endpoints

### Week 6: Production Integration
**Goal:** Deploy with confidence

1. Copy `templates/pre-deploy.sh` to your project
2. Run it before every deployment: `./pre-deploy.sh`
3. All checks must pass before pushing to production

## 🔧 Configuration Templates

### PHPCS (PHP CodeSniffer)

```bash
# Run PHPCS check
composer phpcs

# Auto-fix issues
composer phpcs:fix

# Check specific file
vendor/bin/phpcs path/to/file.php
```

### Pre-Deployment Script

```bash
# Make executable (first time only)
chmod +x pre-deploy.sh

# Run all validation checks
./pre-deploy.sh

# If all checks pass (exit code 0), safe to deploy
```

The script checks for:
- ✅ PHP syntax errors
- ✅ PHPCS violations
- ✅ Test failures
- ✅ Debug code (`var_dump`, `console.log`)
- ✅ Unresolved TODOs
- ✅ Security issues
- ✅ File permissions
- ✅ Committed secrets

## 📖 Using Claude Code

### Starting a Session

```bash
# Navigate to your WordPress project
cd /path/to/your-wordpress-project

# Start Claude Code
claude

# Claude will read your .claude/CLAUDE.md for context
```

### Common Prompts

**Creating ACF Fields:**
```
"Create an ACF field group called 'Team Member Details' with fields: name (text), bio (textarea), photo (image), linkedin (url)"
```

**Debugging:**
```
"This file has a fatal error: Call to undefined function get_field(). Find and fix the cause."
```

**Security:**
```
"Run /security-audit on this file and fix all vulnerabilities"
```

**Performance:**
```
"Run /wp-perf-review on this theme and fix the critical issues"
```

## 🛠️ WordPress Skills Package

Install the community WordPress skills for Claude Code:

```bash
# In a Claude Code session
/plugin marketplace add elvismdev/claude-wordpress-skills
```

Available commands:
- `/wp-perf-review [path]` - Comprehensive performance audit
- `/wp-perf [path]` - Quick performance check
- `/security-audit [path]` - Security vulnerability scan

## 🤝 Contributing

Found a better example or exercise? Contributions welcome!

1. Fork this repository
2. Create a feature branch: `git checkout -b feature/new-exercise`
3. Commit your changes: `git commit -am 'Add new Week 4 exercise'`
4. Push to the branch: `git push origin feature/new-exercise`
5. Submit a pull request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🔗 Resources

- **Claude Code Documentation**: https://code.claude.com/docs
- **WordPress Coding Standards**: https://developer.wordpress.org/coding-standards/
- **ACF Documentation**: https://www.advancedcustomfields.com/resources/
- **WordPress Skills Package**: https://github.com/elvismdev/claude-wordpress-skills

## ⚠️ Important Notes

- **Week 3 Exercise Files**: These contain **intentional bugs** for learning purposes. Do not use in production!
- **Security**: Always run `/security-audit` before deploying WordPress code
- **Performance**: Use `/wp-perf-review` to catch performance issues early
- **Testing**: The pre-deployment script is not a replacement for thorough testing

## 🙋 Support

Questions about this training?
- Review the training materials at your organization's documentation site
- Check your team's support channel
- Consult with your team lead

---

**Remember:** Claude Code is **autonomous** (makes changes) not **advisory** (suggests changes). Always review `git diff` before committing!
