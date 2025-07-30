<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            [
                'title' => 'DangerouslySetInnerHTML',
                'thumbnail' => 'uploads/1732262287805.avif',
                'content' => "Understanding dangerouslySetInnerHTML in React:

A Complete Guide

When working with React, one of the core principles is its ability to render HTML securely. By default, React escapes any content you render to prevent security vulnerabilities, particularly Cross-Site Scripting (XSS) attacks.

However, there are scenarios where developers need to inject raw HTML directly into a React component. This is where dangerouslySetInnerHTML comes into play. In this blog, we’ll explore what dangerouslySetInnerHTML is, how to use it effectively, and the precautions you should take to avoid potential pitfalls.

What Is dangerouslySetInnerHTML?

dangerouslySetInnerHTML is a special React property that allows you to insert raw HTML content into your components. It serves as an alternative to directly using innerHTML in vanilla JavaScript. React requires this property to be used explicitly and with caution, hence the term \"dangerous\".

Why Use dangerouslySetInnerHTML?

There are several use cases where dangerouslySetInnerHTML becomes necessary:
- Rendering Dynamic Content: For example, fetching rich text or HTML strings from a CMS or an API that needs to be displayed on the page.
- Embedding External Markup: You might need to embed external HTML snippets like advertisements or third-party widgets.
- Custom Formatting: Scenarios where users or admins provide custom HTML content to be rendered on the frontend."
            ],
            [
                'title' => 'Importance of Clean Code',
                'thumbnail' => 'uploads/1732251246566.webp',
                'content' => "Writing code is more than just making something work; it's about creating a foundation that can be understood, maintained, and improved by others—or even by you, months later. This is where clean code comes into play.

Clean code isn't just a luxury; it's a necessity for long-term success in software development.

What is Clean Code?

Clean code is a coding style that is:
- Readable: Easy for others (and future you) to understand.
- Maintainable: Designed to accommodate future changes and bug fixes.
- Efficient: Avoids unnecessary complexity and optimizes performance.

A clean codebase doesn’t just run; it thrives under scrutiny and collaboration. As Robert C. Martin, the author of *Clean Code*, says: “Clean code is simple and direct. Clean code reads like well-written prose.”

Why is Clean Code Important?
- Improves Collaboration: In a team environment, clean code is essential. It reduces misunderstandings and makes onboarding new developers faster.
- Simplifies Debugging: Clean code makes it easier to spot bugs because its logic is straightforward and its intent is clear.
- Speeds Up Development: While writing clean code might take more effort initially, it saves countless hours down the road by minimizing technical debt.
- Future-Proofs Your Code: Clean code makes it easier to scale and adapt to new requirements."
            ]
        ];

        foreach ($blogs as $data) {
            Blog::create($data);
        }
    }
}

