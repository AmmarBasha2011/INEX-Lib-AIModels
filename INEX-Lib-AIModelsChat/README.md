# INEX-Lib-AIModelsChat

An Inex-SPA library for interacting with various AI models.

## Overview

This library provides a simple and consistent interface for interacting with a variety of AI models, including:

*   Gemini
*   ChatGPT
*   DeepSeek
*   Claude
*   Qwen
*   LLaMa
*   Phi
*   Mistral
*   Hugging Face
*   Grok

## Installation

1.  Clone this repository into your Inex-SPA `libraries` directory.
2.  Include the `init.php` file in your project:

```php
require_once 'INEX-Lib-AIModelsChat/init.php';
```

## Usage

Each model has its own class with a `chat` method. To use a model, create an instance of its class and call the `chat` method with your message.

### Example

```php
// Use the Gemini model
$gemini = new Gemini();
$response = $gemini->chat('Hello, world!');
echo $response;

// Use the ChatGPT model
$chatGPT = new ChatGPT();
$response = $chatGPT->chat('Hello, world!');
echo $response;
```

## Configuration

To use this library, you will need to create a `.env` file in the root of your project and add your API keys for the models you want to use. The library will automatically load these keys using the `getEnv()` function.

### Example `.env` file

```
GEMINI_API_KEY=your_gemini_api_key
OPENAI_API_KEY=your_openai_api_key
DEEPSEEK_API_KEY=your_deepseek_api_key
CLAUDE_API_KEY=your_claude_api_key
QWEN_API_KEY=your_qwen_api_key
NOVITA_API_KEY=your_novita_api_key
NVIDIA_API_KEY=your_nvidia_api_key
MISTRAL_API_KEY=your_mistral_api_key
HUGGINGFACE_API_KEY=your_huggingface_api_key
XAI_API_KEY=your_xai_api_key
```
