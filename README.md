# Mythical Quest: Labyrinth of Legends — Gold & Black Edition

A PHP-only fantasy board game (no JavaScript). Roll a dice, face events and quests, collect XP & Gold, level up, and reach tile 25 to win.

## Run Locally
```bash
php -S localhost:8000
# open http://localhost:8000/index.php
```

## Deploy to CODD
Upload the whole folder to `~/public_html/Mythical_Quest_GoldBlack/` and visit:
```
https://codd.cs.gsu.edu/~<yourid>/Mythical_Quest_GoldBlack/index.php
```

## Features (Grad-Level)
- Unicode dice roll with CSS shake animation (no JS)
- Dynamic board grid with active tile
- Session-based stats: Level, XP, Gold, Weather, Tile
- Random events & simple quest choices
- Gold & Black theme with gradient background

## Technical Compliance
- ✅ HTML + CSS front-end, PHP server logic only
- ✅ No JavaScript
- ✅ No database (sessions only)

## AI Usage Disclosure
Certain code structure and styling recommendations were assisted by ChatGPT (OpenAI).
All logic, integration, and testing were implemented and verified by the authors.
