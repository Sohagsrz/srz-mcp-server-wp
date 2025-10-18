#!/bin/bash

# SRZ MCP Server WP Installation Script
# This script helps install the prerequisites for the SRZ MCP Server WordPress plugin

echo "SRZ MCP Server WP - Installation Helper"
echo "========================================"
echo ""

# Check if we're in a WordPress directory
if [ ! -f "wp-config.php" ]; then
    echo "Error: This script must be run from the WordPress root directory"
    echo "Please navigate to your WordPress installation directory and run this script again"
    exit 1
fi

echo "✓ WordPress installation detected"
echo ""

# Check if Node.js is installed
if command -v node &> /dev/null; then
    NODE_VERSION=$(node --version)
    echo "✓ Node.js is installed: $NODE_VERSION"
else
    echo "✗ Node.js is not installed"
    echo "Please install Node.js from https://nodejs.org/"
    echo "Then run this script again"
    exit 1
fi

# Check if Composer is installed
if command -v composer &> /dev/null; then
    COMPOSER_VERSION=$(composer --version | head -n1)
    echo "✓ Composer is installed: $COMPOSER_VERSION"
else
    echo "✗ Composer is not installed"
    echo "Please install Composer from https://getcomposer.org/"
    echo "Then run this script again"
    exit 1
fi

echo ""

# Create plugins directory if it doesn't exist
if [ ! -d "wp-content/plugins" ]; then
    echo "Creating wp-content/plugins directory..."
    mkdir -p wp-content/plugins
fi

# Navigate to plugins directory
cd wp-content/plugins

echo "Installing prerequisites..."
echo ""

# Install MCP Adapter
if [ ! -d "mcp-adapter" ]; then
    echo "Cloning MCP Adapter..."
    git clone https://github.com/WordPress/mcp-adapter.git
    if [ $? -eq 0 ]; then
        echo "✓ MCP Adapter cloned successfully"
    else
        echo "✗ Failed to clone MCP Adapter"
        exit 1
    fi
else
    echo "✓ MCP Adapter directory already exists"
fi

# Build MCP Adapter
echo "Building MCP Adapter..."
cd mcp-adapter

echo "Installing NPM dependencies..."
npm install
if [ $? -eq 0 ]; then
    echo "✓ NPM dependencies installed"
else
    echo "✗ Failed to install NPM dependencies"
    exit 1
fi

echo "Installing Composer dependencies..."
composer install
if [ $? -eq 0 ]; then
    echo "✓ Composer dependencies installed"
else
    echo "✗ Failed to install Composer dependencies"
    exit 1
fi

cd ../..

echo ""
echo "Installation completed!"
echo ""
echo "Next steps:"
echo "1. Download and install the Abilities API plugin from:"
echo "   https://github.com/WordPress/abilities-api/releases"
echo ""
echo "2. Activate both plugins in WordPress admin:"
echo "   - Abilities API"
echo "   - MCP Adapter"
echo "   - SRZ MCP Server WP"
echo ""
echo "3. Configure permalinks (Settings > Permalinks) - choose any structure other than 'Plain'"
echo ""
echo "4. Create an application password in WordPress admin (Users > Profile)"
echo ""
echo "5. Use the example configuration files in the examples/ directory to set up:"
echo "   - VS Code MCP integration"
echo "   - Claude Desktop integration"
echo "   - Postman testing collection"
echo ""
echo "For detailed instructions, see the README.md file."
