import express from 'express';
import dotenv from 'dotenv';
import cors from 'cors';
import { GoogleGenerativeAI, HarmCategory, HarmBlockThreshold } from '@google/generative-ai';

// Load environment variables from .env file
dotenv.config();

// --- Configuration ---
const app = express();
const port = 3000; // Port the server will listen on
const MODEL_NAME = "gemini-1.5-flash"; // Specify the model you want to use
const API_KEY = process.env.GOOGLE_API_KEY;

if (!API_KEY) {
    console.error("🔴 Error: GOOGLE_API_KEY not found in .env file.");
    process.exit(1); // Stop the server if key is missing
}

// --- Google AI Client Setup ---
const genAI = new GoogleGenerativeAI(API_KEY);

// --- Middleware ---
app.use(cors()); // Enable Cross-Origin Resource Sharing
app.use(express.json()); // Enable the server to parse JSON request bodies

// --- Routes ---
app.post('/ask', async (req, res) => {
    const { query } = req.body; // Get the query from the request body

    if (!query) {
        console.log("🔴 Received empty query.");
        return res.status(400).json({ error: "Query is required." });
    }

    console.log(`🟢 Received query: "${query}"`);

    try {
        // Get the specific model
        const model = genAI.getGenerativeModel({ model: MODEL_NAME });

        // Configuration for generation (optional, adjust as needed)
        const generationConfig = {
            temperature: 0.8, // Controls randomness (0=deterministic, 1=max creative)
            topK: 1,
            topP: 1,
            maxOutputTokens: 2048, // Max length of the response
        };

        // Safety settings (adjust thresholds as needed)
        const safetySettings = [
            { category: HarmCategory.HARM_CATEGORY_HARASSMENT, threshold: HarmBlockThreshold.BLOCK_MEDIUM_AND_ABOVE },
            { category: HarmCategory.HARM_CATEGORY_HATE_SPEECH, threshold: HarmBlockThreshold.BLOCK_MEDIUM_AND_ABOVE },
            { category: HarmCategory.HARM_CATEGORY_SEXUALLY_EXPLICIT, threshold: HarmBlockThreshold.BLOCK_MEDIUM_AND_ABOVE },
            { category: HarmCategory.HARM_CATEGORY_DANGEROUS_CONTENT, threshold: HarmBlockThreshold.BLOCK_MEDIUM_AND_ABOVE },
        ];

        // --- Call Google AI Gemini API ---
        console.log(`🔵 Calling Gemini (${MODEL_NAME})...`);
        const result = await model.generateContent(
             // You can add context here if needed, e.g.,
             // "You are an assistant knowledgeable about sustainable mining and carbon footprints. Answer the following question:\n\n" + query
             query,
             // generationConfig, // Uncomment if you want to use custom config
             // safetySettings // Uncomment if you want to use custom safety settings
        );

        const response = result.response;
        const aiReply = response.text();

        console.log(`🟢 Gemini Reply: "${aiReply}"`);

        // Send the reply back to the frontend in the expected format
        res.json({ reply: aiReply });

    } catch (error) {
        console.error("🔴 Error calling Google AI API:", error);
        // Check if it's a safety block error
        if (error.response && error.response.promptFeedback?.blockReason) {
             res.status(400).json({ error: `Request blocked due to safety settings: ${error.response.promptFeedback.blockReason}` });
        } else {
            res.status(500).json({ error: "Failed to get response from AI." });
        }
    }
});

// --- Start the Server ---
app.listen(port, () => {
    console.log(`✅ Server listening at http://localhost:${port}`);
    console.log(`✨ Using Google AI Model: ${MODEL_NAME}`);
});