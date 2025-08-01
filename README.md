# Arabic Converter Module

## Overview

The Arabic Converter is a Drupal 10 module that provides a robust solution for on-the-fly transliteration of Latin text into correctly formed Arabic script. It is based on the "Romanization System from Arabic letters to Latinized letters 2007" by the United Nations.

This module provides two main features:
1.  **A Views Field**: A global field named "Arabic Converter" that can take the output of any other text field in a View and display it as Arabic script.
2.  **A Token Suffix**: A `:arabic` suffix that can be appended to any entity field token (e.g., `[node:title:arabic]`) to render its content as Arabic script.

## Installation

1.  Copy the entire `arabic_converter` directory into your Drupal site's `modules/custom` directory.
2.  Navigate to the "Extend" page in your Drupal admin panel (`/admin/modules`).
3.  Find the "Arabic Converter" module in the "Custom" package group.
4.  Check the box to enable it and click "Install".
5.  Clear all Drupal caches by navigating to "Performance" (`/admin/config/development/performance`) and clicking the "Clear all caches" button.

## How to Use

To get accurate Arabic script, you must type your Latin text following these transliteration rules.

### Transliteration Rules

| Feature | How to Type (Latin) | Example | Result (Arabic) |
| :--- | :--- | :--- | :--- |
| **Standard Letters** | Type the corresponding letter. | `kitab` | كتاب |
| **Emphatic Letters** | Use **UPPERCASE**. | `Sayf` (vs. `sayf`) | صيف (vs. سيف) |
| **'Ayn (ع)** | Use a **backtick** (`` ` ``). | ``alam` | علم |
| **Hamzah (ء)** | Use a **single quote** (`'`). | `su'al` | سؤال |
| **Shaddah (Tasydid)** | **Double** the consonant. | `Makkah` | مكّة |
| **Definite Article "Al-"** | Prefix with `al-` (with a hyphen). | `al-Qamar` | القمر |
| **"Al-" Assimilation** | The module handles this automatically. | `al-Shams` | الشمس |

### Usage in Views

1.  Edit the desired View at `/admin/structure/views`.
2.  In the **Fields** section, add the source text field (e.g., `Content: Title`).
3.  Add a new field and search for **"Arabic Converter"** (under the "Global" category).
4.  In the configuration window for the Arabic Converter field, select your source field from the **"Source Field"** dropdown.
5.  Optionally, click on your original source field and check **"Exclude from display"** to only show the Arabic version.
6.  Save the View.

### Usage with Tokens

Use the `:arabic` suffix on any field token.

-   **Node Title**: `[node:title:arabic]`
-   **Taxonomy Term Name**: `[term:name:arabic]`
-   **User Name**: `[user:name:arabic]`
-   **Custom Field**: `[node:field_custom_name:arabic]`
