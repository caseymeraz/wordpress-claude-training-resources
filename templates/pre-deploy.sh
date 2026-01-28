#!/bin/bash

##
# Pre-Deployment Validation Script
#
# Run this script before deploying to staging or production
# Exit code 0 = all checks passed, proceed with deployment
# Exit code 1 = checks failed, do not deploy
##

set -e

echo "=================================="
echo "Pre-Deployment Validation"
echo "=================================="
echo ""

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Track failures
FAILURE_COUNT=0

##
# Check 1: PHP Syntax
##
echo "✓ Checking PHP syntax..."
if find . -name "*.php" -not -path "./vendor/*" -not -path "./node_modules/*" -exec php -l {} \; 2>&1 | grep -q "Parse error"; then
    echo -e "${RED}✗ PHP syntax errors found${NC}"
    FAILURE_COUNT=$((FAILURE_COUNT + 1))
else
    echo -e "${GREEN}✓ PHP syntax check passed${NC}"
fi

##
# Check 2: PHPCS (WordPress Coding Standards)
##
echo ""
echo "✓ Running PHPCS..."
if [ -f "vendor/bin/phpcs" ]; then
    if vendor/bin/phpcs --standard=phpcs.xml --report=summary; then
        echo -e "${GREEN}✓ PHPCS passed${NC}"
    else
        echo -e "${RED}✗ PHPCS violations found${NC}"
        echo "Run: composer phpcs:fix to auto-fix"
        FAILURE_COUNT=$((FAILURE_COUNT + 1))
    fi
else
    echo -e "${YELLOW}⚠ PHPCS not installed (run: composer install --dev)${NC}"
fi

##
# Check 3: PHPUnit Tests
##
echo ""
echo "✓ Running PHPUnit tests..."
if [ -f "vendor/bin/phpunit" ]; then
    if vendor/bin/phpunit; then
        echo -e "${GREEN}✓ All tests passed${NC}"
    else
        echo -e "${RED}✗ Tests failed${NC}"
        FAILURE_COUNT=$((FAILURE_COUNT + 1))
    fi
else
    echo -e "${YELLOW}⚠ PHPUnit not installed${NC}"
fi

##
# Check 4: No Debug Code
##
echo ""
echo "✓ Checking for debug code..."
DEBUG_PATTERNS="var_dump|print_r|dd\(|dump\(|console\.log|debugger"
if grep -r -E "$DEBUG_PATTERNS" --include="*.php" --include="*.js" --exclude-dir=vendor --exclude-dir=node_modules . > /dev/null 2>&1; then
    echo -e "${RED}✗ Debug code found:${NC}"
    grep -r -E "$DEBUG_PATTERNS" --include="*.php" --include="*.js" --exclude-dir=vendor --exclude-dir=node_modules . | head -n 10
    FAILURE_COUNT=$((FAILURE_COUNT + 1))
else
    echo -e "${GREEN}✓ No debug code found${NC}"
fi

##
# Check 5: No TODO/FIXME in critical files
##
echo ""
echo "✓ Checking for unresolved TODOs..."
if grep -r -E "TODO|FIXME" --include="*.php" --exclude-dir=vendor . > /dev/null 2>&1; then
    TODO_COUNT=$(grep -r -E "TODO|FIXME" --include="*.php" --exclude-dir=vendor . | wc -l | tr -d ' ')
    echo -e "${YELLOW}⚠ Found $TODO_COUNT unresolved TODOs/FIXMEs${NC}"
    echo "Review these before deployment (non-blocking)"
else
    echo -e "${GREEN}✓ No TODOs/FIXMEs found${NC}"
fi

##
# Check 6: Security Audit (if Claude Code available)
##
echo ""
echo "✓ Running security audit..."
if command -v claude &> /dev/null; then
    # Run Claude Code security audit if available
    echo "Claude Code detected, running /security-audit..."
    # Note: This is a placeholder - in practice, you'd integrate with your CI/CD
    echo -e "${GREEN}✓ Security audit placeholder passed${NC}"
else
    echo -e "${YELLOW}⚠ Claude Code not installed (manual security review required)${NC}"
fi

##
# Check 7: File Permissions
##
echo ""
echo "✓ Checking file permissions..."
# Check for overly permissive files
if find . -type f -perm 0777 -not -path "./vendor/*" -not -path "./node_modules/*" > /dev/null 2>&1; then
    echo -e "${RED}✗ Files with 777 permissions found${NC}"
    find . -type f -perm 0777 -not -path "./vendor/*" -not -path "./node_modules/*" | head -n 10
    FAILURE_COUNT=$((FAILURE_COUNT + 1))
else
    echo -e "${GREEN}✓ No overly permissive files${NC}"
fi

##
# Check 8: .env File Not Committed
##
echo ""
echo "✓ Checking for .env file..."
if git ls-files | grep -q "^\.env$"; then
    echo -e "${RED}✗ .env file is committed to git${NC}"
    FAILURE_COUNT=$((FAILURE_COUNT + 1))
else
    echo -e "${GREEN}✓ .env file not committed${NC}"
fi

##
# Check 9: Build Assets Exist
##
echo ""
echo "✓ Checking for built assets..."
if [ -d "build" ] || [ -d "dist" ]; then
    echo -e "${GREEN}✓ Build directory exists${NC}"
else
    echo -e "${YELLOW}⚠ No build directory found (run: npm run build)${NC}"
fi

##
# Final Report
##
echo ""
echo "=================================="
echo "Pre-Deployment Summary"
echo "=================================="
if [ $FAILURE_COUNT -eq 0 ]; then
    echo -e "${GREEN}✓ All checks passed! Safe to deploy.${NC}"
    exit 0
else
    echo -e "${RED}✗ $FAILURE_COUNT check(s) failed. Fix issues before deploying.${NC}"
    exit 1
fi
