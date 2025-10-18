#!/usr/bin/env node

const { Server } = require('@modelcontextprotocol/sdk/server/index.js');
const { StdioServerTransport } = require('@modelcontextprotocol/sdk/server/stdio.js');
const {
  CallToolRequestSchema,
  ListToolsRequestSchema,
} = require('@modelcontextprotocol/sdk/types.js');

class SimpleMCPServer {
  constructor() {
    this.server = new Server(
      {
        name: 'simple-mcp-server',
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
      return {
        tools: [
          {
            name: 'hello',
            description: 'Say hello',
            inputSchema: {
              type: 'object',
              properties: {
                name: {
                  type: 'string',
                  description: 'Name to greet'
                }
              },
              required: []
            }
          },
          {
            name: 'get-time',
            description: 'Get current time',
            inputSchema: {
              type: 'object',
              properties: {},
              required: []
            }
          }
        ]
      };
    });

    this.server.setRequestHandler(CallToolRequestSchema, async (request) => {
      const { name, arguments: args } = request.params;
      
      if (name === 'hello') {
        const nameToGreet = args?.name || 'World';
        return {
          content: [{
            type: 'text',
            text: `Hello, ${nameToGreet}!`
          }]
        };
      }
      
      if (name === 'get-time') {
        return {
          content: [{
            type: 'text',
            text: `Current time: ${new Date().toISOString()}`
          }]
        };
      }
      
      return {
        content: [{
          type: 'text',
          text: `Unknown tool: ${name}`
        }]
      };
    });
  }

  async run() {
    const transport = new StdioServerTransport();
    await this.server.connect(transport);
  }
}

const server = new SimpleMCPServer();
server.run().catch(console.error);

