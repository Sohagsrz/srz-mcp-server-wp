#!/usr/bin/env node

const { Server } = require('@modelcontextprotocol/sdk/server/index.js');
const { StdioServerTransport } = require('@modelcontextprotocol/sdk/server/stdio.js');
const {
  CallToolRequestSchema,
  ListToolsRequestSchema,
} = require('@modelcontextprotocol/sdk/types.js');

// Use built-in fetch for Node.js 18+
const fetch = globalThis.fetch || require('node-fetch');

class WordPressMCPServer {
  constructor() {
    this.server = new Server(
      {
        name: 'srz-mcp-server',
        version: '1.0.0',
      },
      {
        capabilities: {
          tools: {},
        },
      }
    );

    this.setupHandlers();
  }

  setupHandlers() {
    this.server.setRequestHandler(ListToolsRequestSchema, async () => {
      try {
        const response = await fetch('http://wp.test/wp-json/srz-mcp-server/v1/mcp', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Basic ' + Buffer.from('sohag:voEp W49R jChy I21S NypY 0iSs').toString('base64')
          },
          body: JSON.stringify({
            jsonrpc: '2.0',
            method: 'tools/list',
            id: 'list-tools'
          })
        });

        const data = await response.json();
        
        if (data.result && data.result.tools) {
          return {
            tools: data.result.tools.map(tool => ({
              name: tool.name,
              description: tool.description,
              inputSchema: {
                type: 'object',
                properties: tool.inputSchema?.properties || {},
                required: tool.inputSchema?.required || []
              }
            }))
          };
        }
        
        return { tools: [] };
      } catch (error) {
        console.error('Error listing tools:', error);
        return { tools: [] };
      }
    });

    this.server.setRequestHandler(CallToolRequestSchema, async (request) => {
      try {
        const response = await fetch('http://wp.test/wp-json/srz-mcp-server/v1/mcp', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Basic ' + Buffer.from('sohag:voEp W49R jChy I21S NypY 0iSs').toString('base64')
          },
          body: JSON.stringify({
            jsonrpc: '2.0',
            method: 'tools/call',
            params: {
              name: request.params.name,
              arguments: request.params.arguments || {}
            },
            id: 'call-tool'
          })
        });

        const data = await response.json();
        
        if (data.result && data.result.content) {
          return {
            content: data.result.content
          };
        }
        
        return {
          content: [{
            type: 'text',
            text: JSON.stringify(data, null, 2)
          }]
        };
      } catch (error) {
        console.error('Error calling tool:', error);
        return {
          content: [{
            type: 'text',
            text: `Error: ${error.message}`
          }]
        };
      }
    });
  }

  async run() {
    const transport = new StdioServerTransport();
    await this.server.connect(transport);
  }
}

const server = new WordPressMCPServer();
server.run().catch(console.error);