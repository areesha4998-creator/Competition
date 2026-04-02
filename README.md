# VeriTrust AI: Fake News Detection System 🛡️

VeriTrust AI is a high-performance, web-based tool designed to detect and combat fake news using the advanced reasoning capabilities of the **Google Gemini 2.5 Flash API** (Free Tier). 

This project follows a rigorous 5-phase architectural lifecycle and utilizes a robust **Retrieval-Augmented Generation (RAG)** pipeline optimized for a **PHP/XAMPP** environment.

---

## 🛠️ Technology Stack (PHP / XAMPP)

- **Frontend:** HTML5, CSS3, JavaScript (Vanilla/jQuery) - Served natively for a lightweight, fast UI featuring the Semantic Search bar.
- **Backend Environment:** PHP 8.x running on Apache (XAMPP).
- **Core Reasoning Engine:** Google Gemini 2.5 Flash API (via PHP cURL/REST).
- **Relational Database:** MySQL (XAMPP) for caching, user data, and system logs.
- **RAG / Semantic Search Engine:** A Hybrid PHP approach using MySQL Full-Text search and server-side logic to perform context-aware text retrieval.
- **External Integration:** NewsAPI.org for dynamic, real-time fact retrieval.

---

## 🧠 The RAG Workflow & Semantic Search

**What is RAG and how does it relate to the Search Bar?**
Retrieval-Augmented Generation (RAG) is the exact engine that powers the **Semantic Search Bar** on the frontend. When a user types a news snippet or claim into the search bar, the system doesn't just do a basic keyword match. RAG allows the system to *understand the context and intent (semantics)* of the search, retrieve trusted facts, and then use Gemini to generate an intelligent response!

### 1. The Retrieval Phase (Semantic Search)
1. **User Input / Search Bar:** The user submits a suspect news article, headline, or claim via the main search bar on the UI.
2. **Semantic Context Fetching:** The PHP backend instantly takes that input and performs a "Smart Search" against the local "Knowledge Base" (MySQL) and external live sources (NewsAPI.org). Instead of just looking for exact words, it retrieves trusted articles that have the same *meaning* and *context* (Semantic Search) as the user's input.
3. **Fact Aggregation:** The backend compiles the most relevant, trusted articles and facts it just retrieved.

### 2. The Augmented Generation Phase
4. **Prompt Construction (Augmentation):** The PHP server constructs a specialized prompt. It says: *"Based on these verified trusted sources we just retrieved from the semantic search [Insert Facts Here], evaluate the truthfulness of this user's search input [Insert User Search Input Here]."*
5. **LLM Evaluation (Generation):** This highly contextual prompt is sent to the **Gemini 2.5 Flash API** via PHP cURL.
6. **Verdict Output:** Gemini analyzes the user's search against the retrieved facts, applies reasoning, and returns a JSON response containing a Veracity Score, detailed explanations, and source citations.
7. **Display:** The PHP backend renders a beautiful, easy-to-read result card right below the search bar.

---

## 📅 Roadmap Lifecycle

1. **Phase 1: Planning (Completed)** - Architecture design and documentation.
2. **Phase 2: Core Engine** - Integrate Gemini API, finalize the RAG smart search, and build the PHP reasoning engine.
3. **Phase 3: Validation & Stress** - Build the PHP 'Edge-case Handler' and the 1,000,000-record batch processing stress test script.
4. **Phase 4: Security & Middleware** - Implement PHP JWT Auth, input validation, and rate-limiting.
5. **Phase 5: Ecosystem** - Connect external webhooks, NewsAPI, and set up Windows background jobs for continuous indexing.
