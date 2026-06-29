<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>CineMate — Профиль пользователя</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Roboto', system-ui, sans-serif;
        }

        :root {
            --bg-dark: #05060f;
            --card-bg: #0f111a;
            --accent-gold: #ffc107;
            --text-white: #ffffff;
            --text-muted: #b0b0b0;
            --sidebar-gray: #b8b8c5;
            --border-light: #252836;
        }

        body {
            background: var(--bg-dark);
            color: var(--text-white);
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .side-menu {
            width: 260px;
            background: var(--sidebar-gray);
            color: #111;
            padding: 32px 24px;
            flex-shrink: 0;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-list {
            list-style: none;
        }

        .nav-list li {
            margin: 22px 0;
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-list li:hover {
            color: #000;
            font-weight: 700;
            transform: translateX(5px);
        }

        .content-area {
            flex: 1;
            padding: 36px 48px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 50px;
        }

        .project-contacts {
            font-size: 20px;
            font-weight: 500;
            color: #ddd;
        }

        .right-links {
            display: flex;
            gap: 32px;
        }

        .right-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .right-links a:hover {
            color: #ccc;
        }

        .hero-block {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 50px;
            align-items: center;
            margin-bottom: 80px;
        }

        .hero-block h1 {
            font-size: 56px;
            margin-bottom: 16px;
        }

        .hero-block p {
            color: var(--text-muted);
            margin-bottom: 28px;
            font-size: 18px;
        }

        .search-input {
            width: 100%;
            max-width: 400px;
            background: transparent;
            border: 2px solid var(--accent-gold);
            padding: 12px 18px;
            border-radius: 60px;
            color: white;
            font-size: 16px;
            outline: none;
            margin-bottom: 24px;
        }

        .search-input:focus {
            border-color: #ffd700;
            box-shadow: 0 0 8px rgba(255, 193, 7, 0.3);
        }

        .action-buttons {
            display: flex;
            gap: 16px;
        }

        .btn {
            padding: 10px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
            border: none;
        }

        .btn-outline-light {
            background: transparent;
            border: 1px solid white;
            color: white;
        }

        .btn-outline-light:hover {
            background: rgba(255,255,255,0.1);
        }

        .btn-gold {
            background: var(--accent-gold);
            color: #111;
        }

        .btn-gold:hover {
            background: #e0a800;
            transform: scale(0.97);
        }

        .hero-img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 25px -10px rgba(0,0,0,0.5);
        }

        .section-wrap {
            margin-top: 80px;
            text-align: center;
        }

        .section-wrap h2 {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .section-wrap p {
            color: var(--text-muted);
            margin-bottom: 36px;
            font-size: 18px;
        }

        .movies-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(210px, 260px));
            justify-content: center;
            gap: 30px;
            margin: 0 auto;
        }

        @media (max-width: 1050px) {
            .movies-grid {
                grid-template-columns: repeat(2, minmax(220px, 280px));
            }
        }

        @media (max-width: 650px) {
            .movies-grid {
                grid-template-columns: 1fr;
                justify-items: center;
            }
            .movie-card {
                max-width: 300px;
                width: 100%;
            }
        }

        .movie-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            overflow: hidden;
            transition: 0.25s;
            cursor: pointer;
            text-align: left;
        }

        .movie-card:hover {
            transform: translateY(-6px);
            border-color: #555;
            box-shadow: 0 20px 28px -12px black;
        }

        .movie-poster {
            width: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            background: #1a1d2b;
        }

        .movie-info {
            padding: 14px 14px 18px;
        }

        .movie-title {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .movie-meta {
            color: #bbbbcc;
            font-size: 13px;
            margin: 6px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .stars {
            color: var(--accent-gold);
            letter-spacing: 2px;
        }

        .catalog-wrapper {
            margin-top: 110px;
            text-align: center;
        }

        .catalog-wrapper h2 {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .catalog-desc {
            max-width: 580px;
            margin: 0 auto 40px auto;
            color: var(--text-muted);
        }

        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
            margin-bottom: 48px;
        }

        .filter-bar input, .filter-bar select {
            background: #0f111a;
            border: 1px solid #2c2f3c;
            padding: 12px 20px;
            border-radius: 60px;
            color: white;
            font-size: 14px;
            min-width: 170px;
            outline: none;
        }

        .filter-bar input:focus, .filter-bar select:focus {
            border-color: #777;
        }

        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .catalog-card {
            background: var(--card-bg);
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #252836;
            transition: 0.25s;
            cursor: pointer;
            display: flex;
            flex-direction: column;
        }

        .catalog-card:hover {
            transform: translateY(-5px);
            border-color: #555;
            box-shadow: 0 20px 30px -12px black;
        }

        .catalog-card img {
            width: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            display: block;
        }

        .catalog-info {
            padding: 16px 14px 20px;
            text-align: left;
        }

        .catalog-info h3 {
            font-size: 18px;
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: white;
        }

        .catalog-info p {
            color: #cacddb;
            font-size: 14px;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .movie-detail-section {
            margin-top: 110px;
            background: var(--card-bg);
            border-radius: 32px;
            border: 1px solid var(--border-light);
            padding: 40px;
        }

        .movie-detail-title {
            font-size: 36px;
            margin-bottom: 24px;
            text-align: center;
            color: white;
        }

        .movie-two-columns {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }

        .movie-left-col {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .movie-poster-large {
            width: 100%;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 30px -10px black;
        }

        .movie-poster-large img {
            width: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            display: block;
        }

        .poster-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .poster-btn {
            padding: 12px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            border: none;
            background: transparent;
            color: white;
            border: 1px solid #555;
            width: 100%;
            font-size: 15px;
        }

        .poster-btn:hover {
            background: #555;
            color: white;
            transform: scale(0.98);
        }

        .movie-right-col h2 {
            font-size: 42px;
            margin-bottom: 16px;
            color: white;
        }

        .movie-description {
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 24px;
            font-size: 16px;
        }

        .info-summary-block {
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            border-radius: 20px;
            border-left: 4px solid #555;
            margin-top: 20px;
        }

        .info-summary-block p {
            margin: 10px 0;
            color: #ddd;
            font-size: 15px;
        }

        .info-summary-block strong {
            color: white;
        }

        .reviews-wrapper {
            display: flex;
            gap: 48px;
            margin-top: 32px;
            align-items: flex-start;
        }

        .reviews-title-left {
            flex: 0 0 200px;
            font-size: 28px;
            font-weight: 700;
            color: white;
            border-left: 4px solid #555;
            padding-left: 20px;
            margin-top: 8px;
        }

        .reviews-cards-right {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .review-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid #2c2f3c;
        }

        .review-author {
            font-weight: 700;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: white;
        }

        .review-author span {
            color: #aaa !important;
        }

        .review-rating {
            color: var(--accent-gold);
            margin-bottom: 12px;
        }

        .review-text {
            color: #bbb;
            line-height: 1.4;
        }

        .register-section {
            margin-top: 110px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
        }

        .register-form {
            background: var(--card-bg);
            border-radius: 32px;
            border: 1px solid var(--border-light);
            padding: 40px;
        }

        .register-form h2 {
            font-size: 36px;
            margin-bottom: 16px;
        }

        .register-form p {
            color: var(--text-muted);
            margin-bottom: 32px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #ddd;
        }

        .form-group input {
            width: 100%;
            background: rgba(255, 193, 7, 0.08);
            border: 2px solid var(--accent-gold);
            padding: 14px 18px;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #ffd700;
            background: rgba(255, 193, 7, 0.15);
            box-shadow: 0 0 8px rgba(255, 193, 7, 0.3);
        }

        .register-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 32px;
        }

        .register-link {
            color: #aaa;
            text-decoration: none;
            transition: 0.2s;
        }

        .register-link:hover {
            color: var(--accent-gold);
        }

        .register-btn {
            background: var(--accent-gold);
            color: #111;
            padding: 12px 32px;
            border-radius: 40px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .register-btn:hover {
            background: #e0a800;
            transform: scale(0.97);
        }

        .profile-card {
            background: var(--card-bg);
            border-radius: 32px;
            border: 1px solid var(--border-light);
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 16px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: #2a2d3a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: 700;
            color: var(--accent-gold);
        }

        .profile-info h3 {
            font-size: 24px;
            margin-bottom: 6px;
        }

        .profile-badge {
            display: inline-block;
            background: rgba(255, 193, 7, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            color: var(--accent-gold);
        }

        .profile-stats {
            display: flex;
            gap: 24px;
            margin: 16px 0;
            padding: 16px 0;
            border-top: 1px solid #2c2f3c;
            border-bottom: 1px solid #2c2f3c;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent-gold);
        }

        .stat-label {
            font-size: 12px;
            color: #aaa;
        }

        .profile-desc {
            color: var(--text-muted);
            line-height: 1.5;
            margin: 8px 0;
        }

        .edit-profile-btn {
            background: transparent;
            border: 1px solid #555;
            color: white;
            padding: 12px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 16px;
        }

        .edit-profile-btn:hover {
            background: #555;
        }

        .stats-section {
            margin-top: 110px;
        }

        .stats-title {
            font-size: 36px;
            margin-bottom: 32px;
            text-align: center;
            color: white;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 48px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 28px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 18px;
            color: #aaa;
            margin-bottom: 12px;
        }

        .stat-main {
            font-size: 48px;
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 8px;
        }

        .stat-change {
            font-size: 14px;
            color: #4caf50;
        }

        .stats-grid-2cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 48px;
        }

        .stats-block {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 28px;
        }

        .stats-block h3 {
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--accent-gold);
        }

        .activity-chart {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .chart-day {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chart-day span:first-child {
            width: 40px;
            font-size: 14px;
            color: #aaa;
        }

        .chart-bar {
            flex: 1;
            height: 32px;
            background: rgba(255, 193, 7, 0.15);
            border-radius: 16px;
            overflow: hidden;
        }

        .chart-fill {
            height: 100%;
            background: var(--accent-gold);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: #111;
            font-weight: 600;
            font-size: 12px;
        }

        .genre-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .genre-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .genre-name {
            width: 100px;
            font-size: 14px;
        }

        .genre-bar {
            flex: 1;
            height: 28px;
            background: rgba(255, 193, 7, 0.15);
            border-radius: 14px;
            overflow: hidden;
        }

        .genre-fill {
            height: 100%;
            background: var(--accent-gold);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: #111;
            font-weight: 600;
            font-size: 12px;
        }

        .years-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .year-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .year-name {
            width: 60px;
            font-size: 14px;
        }

        .year-bar {
            flex: 1;
            height: 28px;
            background: rgba(255, 193, 7, 0.15);
            border-radius: 14px;
            overflow: hidden;
        }

        .year-fill {
            height: 100%;
            background: var(--accent-gold);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: #111;
            font-weight: 600;
            font-size: 12px;
        }

        .watch-room {
            margin-top: 110px;
            background: var(--card-bg);
            border-radius: 32px;
            border: 1px solid var(--border-light);
            padding: 40px;
        }

        .watch-room-title {
            font-size: 36px;
            margin-bottom: 16px;
            text-align: center;
            color: white;
        }

        .watch-room-sub {
            text-align: center;
            color: var(--text-muted);
            margin-bottom: 32px;
            font-size: 16px;
        }

        .watch-room-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 32px;
        }

        .video-player {
            background: #000;
            border-radius: 24px;
            overflow: hidden;
            aspect-ratio: 16 / 9;
        }

        .video-player iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .player-controls {
            margin-top: 16px;
            display: flex;
            justify-content: center;
            gap: 16px;
        }

        .time-display {
            background: rgba(0,0,0,0.5);
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 14px;
            color: white;
        }

        .chat-panel {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 24px;
            border: 1px solid var(--border-light);
            display: flex;
            flex-direction: column;
            height: 500px;
        }

        .chat-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header h3 {
            font-size: 18px;
        }

        .chat-messages {
            flex: 1;
            padding: 16px 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .chat-message {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .message-author {
            font-weight: 600;
            font-size: 13px;
            color: var(--accent-gold);
        }

        .message-text {
            font-size: 14px;
            color: #ddd;
            background: rgba(255,255,255,0.05);
            padding: 8px 12px;
            border-radius: 16px;
            word-wrap: break-word;
        }

        .chat-input-area {
            padding: 16px 20px;
            border-top: 1px solid var(--border-light);
            display: flex;
            gap: 12px;
        }

        .chat-input {
            flex: 1;
            background: #0f111a;
            border: 1px solid #2c2f3c;
            padding: 10px 16px;
            border-radius: 40px;
            color: white;
            outline: none;
        }

        .chat-input:focus {
            border-color: var(--accent-gold);
        }

        .chat-send {
            background: var(--accent-gold);
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            color: #111;
        }

        .chat-send:hover {
            background: #e0a800;
        }

        .participants-section {
            margin-top: 32px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 20px;
            padding: 20px;
        }

        .participants-title {
            font-size: 18px;
            margin-bottom: 16px;
            color: var(--accent-gold);
        }

        .participants-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .participant {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.05);
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 14px;
        }

        .participant-host {
            background: rgba(255, 193, 7, 0.2);
            border: 1px solid var(--accent-gold);
        }

        .participant-badge {
            font-size: 10px;
            color: var(--accent-gold);
        }

        /* ========= ЛЕНТА РЕЦЕНЗИЙ ========= */
        .reviews-feed {
            margin-top: 110px;
            background: var(--card-bg);
            border-radius: 32px;
            border: 1px solid var(--border-light);
            padding: 40px;
        }

        .reviews-feed-title {
            font-size: 36px;
            margin-bottom: 16px;
            text-align: center;
            color: white;
        }

        .reviews-feed-sub {
            text-align: center;
            color: var(--text-muted);
            margin-bottom: 32px;
            font-size: 16px;
        }

        .write-review-btn {
            display: block;
            width: fit-content;
            margin: 0 auto 40px auto;
            background: var(--accent-gold);
            color: #111;
            padding: 12px 32px;
            border-radius: 40px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            font-size: 16px;
        }

        .write-review-btn:hover {
            background: #e0a800;
            transform: scale(0.97);
        }

        .reviews-feed-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .review-card-new {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 24px;
            padding: 20px;
            border: 1px solid var(--border-light);
            transition: 0.2s;
            text-align: center;
        }

        .review-card-new:hover {
            border-color: var(--accent-gold);
            transform: translateY(-4px);
        }

        .review-username {
            font-size: 20px;
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 16px;
        }

        .review-big-poster {
            width: 100%;
            aspect-ratio: 2 / 3;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 16px;
            background: #1a1d2b;
        }

        .review-big-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .review-comment {
            color: #ddd;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 16px;
            text-align: left;
        }

        .review-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .review-rating-badge {
            background: rgba(255, 193, 7, 0.15);
            padding: 4px 12px;
            border-radius: 40px;
            font-weight: 700;
            color: var(--accent-gold);
            font-size: 13px;
        }

        .review-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .review-tag-small {
            background: rgba(255, 255, 255, 0.08);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            color: #aaa;
        }

        .review-likes {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            color: #aaa;
            transition: 0.2s;
            font-size: 13px;
        }

        .review-likes:hover {
            color: var(--accent-gold);
        }

        /* ========= ПРОФИЛЬ ПОЛЬЗОВАТЕЛЯ ========= */
        .user-profile {
            margin-top: 110px;
            background: var(--card-bg);
            border-radius: 32px;
            border: 1px solid var(--border-light);
            padding: 40px;
        }

        .profile-header-large {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .profile-avatar-large {
            width: 100px;
            height: 100px;
            background: #2a2d3a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: 700;
            color: var(--accent-gold);
        }

        .profile-info-large h2 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .profile-stats-large {
            display: flex;
            gap: 30px;
            margin-top: 12px;
        }

        .profile-stat-item {
            text-align: center;
        }

        .profile-stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--accent-gold);
        }

        .profile-stat-label {
            font-size: 13px;
            color: #aaa;
        }

        .profile-bio {
            color: var(--text-muted);
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-light);
        }

        .profile-lists-title, .profile-reviews-title {
            font-size: 28px;
            margin: 32px 0 24px 0;
            color: white;
        }

        .lists-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .list-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--border-light);
            transition: 0.2s;
        }

        .list-card:hover {
            border-color: var(--accent-gold);
        }

        .list-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .list-count {
            font-size: 13px;
            color: var(--accent-gold);
            margin-bottom: 12px;
        }

        .list-desc {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.4;
        }

        .user-reviews-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .user-review-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--border-light);
        }

        .user-review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .user-review-rating {
            color: var(--accent-gold);
            font-weight: 700;
        }

        .user-review-text {
            color: #ddd;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 900px) {
            .side-menu { display: none; }
            .hero-block { grid-template-columns: 1fr; text-align: center; }
            .hero-block h1 { font-size: 44px; }
            .search-input, .action-buttons { margin-left: auto; margin-right: auto; justify-content: center; }
            .content-area { padding: 24px 20px; }
            .hero-img { max-width: 280px; margin: 0 auto; }
            .movie-two-columns { grid-template-columns: 1fr; gap: 30px; }
            .reviews-wrapper { flex-direction: column; gap: 24px; }
            .reviews-title-left { border-left: none; border-bottom: 2px solid #555; padding-left: 0; padding-bottom: 12px; text-align: center; flex: auto; }
            .reviews-cards-right { grid-template-columns: 1fr; }
            .movie-detail-section { padding: 24px; }
            .register-section { grid-template-columns: 1fr; gap: 32px; }
            .stats-cards { grid-template-columns: 1fr; }
            .stats-grid-2cols { grid-template-columns: 1fr; }
            .watch-room-layout { grid-template-columns: 1fr; }
            .chat-panel { height: 400px; }
            .reviews-feed-grid { grid-template-columns: 1fr; }
            .lists-grid { grid-template-columns: 1fr; }
            .user-reviews-grid { grid-template-columns: 1fr; }
            .profile-header-large { flex-direction: column; text-align: center; }
        }

        .footer {
            margin-top: 100px;
            padding: 28px;
            border-top: 1px solid #252836;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>

<div class="app-layout">
    <aside class="side-menu">
        <div class="logo">🎬 CineMate</div>
        <ul class="nav-list">

        </ul>
    </aside>

    <main class="content-area">
        <div class="top-bar">
            <div class="project-contacts">О проекте · Контакты</div>
<div class="right-links">
<nav class="nav-links">

    <a href="index.php">🏠 Главная</a>

    <a href="catalog.php">🎬 Каталог</a>


    <a href="profile.php">👤 Личный кабинет</a>

    <a href="register.php">🔑 Вход / Регистрация</a>

</nav>
</div>
        </div>

<div class="hero-block">
    <div>
        <h1>Главная</h1>
        <p>Рекомендации, новинки и топ недели — всё на одном экране.</p>
        <input type="text" class="search-input" placeholder="Поиск по фильмам" id="globalSearch">
        <div class="action-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <button class="btn btn-gold" onclick="location.href='profile.php'">👤 Профиль</button>
            <?php else: ?>
                <button class="btn btn-gold" onclick="location.href='login.php'">Войти</button>
                <button class="btn btn-outline-light" onclick="location.href='register.php'">Регистрация</button>
            <?php endif; ?>
        </div>
    </div>
    <!-- ===== КАРТИНКА КИНОАФИША ===== -->
    <img src="assets/images/cinemate-cover.jpg" alt="Киноафиша" class="hero-img">
</div>

<div class="section-wrap">
    <h2>Новинки</h2>
    <p>Карусель свежих релизов — выберите фильм за секунды.</p>
    <div class="movies-grid">
        <!-- Проект Конец Света -->
        <div class="movie-card" onclick="location.href='movie.php?id=1'">
            <img class="movie-poster" src="assets/images/project-end-of-world.jpg" alt="Проект Конец Света">
            <div class="movie-info">
                <div class="movie-title">Проект Конец Света</div>
                <div class="movie-meta">2026 • 7.8 <span class="stars">★★★★★</span></div>
            </div>
        </div>
        
        <!-- Дьявол носит Prada -->
        <div class="movie-card" onclick="location.href='movie.php?id=2'">
            <img class="movie-poster" src="assets/images/devil-wears-prada.jpg" alt="Дьявол носит Prada">
            <div class="movie-info">
                <div class="movie-title">Дьявол носит Prada</div>
                <div class="movie-meta">2026 • 8.1 <span class="stars">★★★★★</span></div>
            </div>
        </div>
        
        <!-- Смотрите как они бегут -->
        <div class="movie-card" onclick="location.href='movie.php?id=3'">
            <img class="movie-poster" src="assets/images/see-how-they-run.jpg" alt="Смотрите как они бегут">
            <div class="movie-info">
                <div class="movie-title">Смотрите как они бегут</div>
                <div class="movie-meta">2025 • 8.0 <span class="stars">★★★★☆</span></div>
            </div>
        </div>
        
        <!-- Дюна 3 -->
        <div class="movie-card" onclick="location.href='movie.php?id=4'">
            <img class="movie-poster" src="assets/images/dune-holy-war.jpg" alt="Дюна 3">
            <div class="movie-info">
                <div class="movie-title">Дюна 3</div>
                <div class="movie-meta">2025 • 7.9 <span class="stars">★★★★☆</span></div>
            </div>
        </div>
    </div>
</div>

<div class="section-wrap">
    <h2>Топ недели</h2>
    <p>Самые обсуждаемые фильмы недели.</p>
    <div class="movies-grid">
        <!-- Бесславные ублюдки -->
        <div class="movie-card" onclick="location.href='movie.php?id=5'">
            <img class="movie-poster" src="assets/images/inglorious-bastards.jpg" alt="Бесславные ублюдки">
            <div class="movie-info">
                <div class="movie-title">Бесславные ублюдки</div>
                <div class="movie-meta">#1 место</div>
            </div>
        </div>
        
        <!-- Гонка -->
        <div class="movie-card" onclick="location.href='movie.php?id=6'">
            <img class="movie-poster" src="assets/images/rush.jpg" alt="Гонка">
            <div class="movie-info">
                <div class="movie-title">Гонка</div>
                <div class="movie-meta">#2 место</div>
            </div>
        </div>
        
        <!-- Законопослушный гражданин -->
        <div class="movie-card" onclick="location.href='movie.php?id=7'">
            <img class="movie-poster" src="assets/images/law-abiding-citizen.jpg" alt="Законопослушный гражданин">
            <div class="movie-info">
                <div class="movie-title">Законопослушный гражданин</div>
                <div class="movie-meta">#3 место</div>
            </div>
        </div>
        
        <!-- Оно -->
        <div class="movie-card" onclick="location.href='movie.php?id=8'">
            <img class="movie-poster" src="assets/images/it.jpg" alt="Оно">
            <div class="movie-info">
                <div class="movie-title">Оно</div>
                <div class="movie-meta">#4 место</div>
            </div>
        </div>
    </div>
</div>

        <div class="catalog-wrapper">
            <h2>🎬 Каталог фильмов</h2>
            <div class="catalog-desc">2 строки по 3 фильма — все постеры одинакового размера</div>
            <div class="filter-bar">
                <input type="text" id="catalogSearch" placeholder="🔍 Название фильма">
                <select id="genreSelect"><option value="all">Все жанры</option><option value="вестерн">Вестерн</option><option value="фэнтези">Фэнтези</option><option value="фантастика">Фантастика</option><option value="криминал">Криминал</option><option value="боевик">Боевик</option></select>
                <select id="ratingSelect"><option value="all">Любой рейтинг</option><option value="8">8+ ★</option><option value="7">7+ ★</option></select>
            </div>
            <div class="catalog-grid" id="catalogGrid"></div>
        </div>

<div class="movie-detail-section">
    <div class="movie-detail-title">🎞️ Карточка фильма</div>
    <div class="movie-two-columns">
        <div class="movie-left-col">
            <div class="movie-poster-large">
                <img src="assets/images/once-upon-a-time.jpg" alt="Однажды в Голливуде">
            </div>
            <div class="poster-actions">
                <button class="poster-btn">🎬 Буду смотреть</button>
                <button class="poster-btn">✅ Просмотрено</button>
                <button class="poster-btn">⭐ Оценить</button>
            </div>
        </div>
        <div class="movie-right-col">
            <h2>Однажды в Голливуде</h2>
            <div class="movie-description">1969 год, золотой век Голливуда уже закончился. Известный актёр Рик Далтон и его дублёр Клифф Бут пытаются найти своё место в стремительно меняющемся мире киноиндустрии.</div>
            <div class="info-summary-block">
                <p><strong>📅 Год выпуска:</strong> 2019</p>
                <p><strong>🎭 Жанр:</strong> Драма, Комедия</p>
                <p><strong>🎬 Режиссёр:</strong> Квентин Тарантино</p>
                <p><strong>⭐ Рейтинг:</strong> 8.4 / 10</p>
                <p><strong>⏱ Длительность:</strong> 161 мин.</p>
                <p><strong>🌍 Страна:</strong> США, Великобритания</p>
            </div>
        </div>
    </div>
    <div class="reviews-wrapper">
        <div class="reviews-title-left">📝 Рецензии зрителей</div>
        <div class="reviews-cards-right">
            <div class="review-card">
                <div class="review-author">Гуу <span>• 8.7</span></div>
                <div class="review-rating">★★★★★</div>
                <div class="review-text">Сильная режиссура и отличная атмосфера 60-х.</div>
            </div>
            <div class="review-card">
                <div class="review-author">Илья <span>• 7.9</span></div>
                <div class="review-rating">★★★★☆</div>
                <div class="review-text">Понравилась атмосфера фильма, но немного затянуто в середине.</div>
            </div>
            <div class="review-card">
                <div class="review-author">Мария <span>• 8.2</span></div>
                <div class="review-rating">★★★★★</div>
                <div class="review-text">Неожиданные повороты и шикарный саундтрек.</div>
            </div>
            <div class="review-card">
                <div class="review-author">Денис <span>• 7.4</span></div>
                <div class="review-rating">★★★★☆</div>
                <div class="review-text">Местами затянуто, но актёрская игра и финал восхищают.</div>
            </div>
        </div>
    </div>
</div>

        <div class="register-section">
            <div class="register-form">
                <h2>Регистрация</h2>
                <p>Создайте аккаунт, чтобы добавлять фильмы в списки и писать рецензии.</p>
                <div class="form-group"><label>Email</label><input type="email" placeholder="name@example.com" value="name@example.com"></div>
                <div class="form-group"><label>Пароль</label><input type="password" placeholder="********" value="password123"></div>
                <div class="register-buttons"><a href="#" class="register-link">Уже есть аккаунт? Войти</a><button class="register-btn">Зарегистрироваться</button></div>
            </div>
            <div class="profile-card">
                <div class="profile-header"><div class="profile-avatar">В</div><div class="profile-info"><h3>Васильченко.Т</h3><span class="profile-badge">⭐ Премиум-доступ</span><span class="profile-badge" style="margin-left:8px;">❤️ Любит драмы</span></div></div>
                <div class="profile-stats"><div class="stat-item"><div class="stat-value">156</div><div class="stat-label">Просмотров</div></div><div class="stat-item"><div class="stat-value">23</div><div class="stat-label">Рецензий</div></div><div class="stat-item"><div class="stat-value">48</div><div class="stat-label">В списках</div></div></div>
                <div class="profile-desc">Статистика просмотров и ваши действия в одном месте.</div>
                <button class="edit-profile-btn">✏️ Редактировать профиль</button>
            </div>
        </div>

        <div class="stats-section">
            <div class="stats-title">📊 Статистика</div>
            <div class="stats-cards">
                <div class="stat-card"><h3>Просмотрено</h3><div class="stat-main">42</div><div class="stat-change">+5 за месяц</div></div>
                <div class="stat-card"><h3>В списках</h3><div class="stat-main">18</div><div class="stat-change">+2 за месяц</div></div>
                <div class="stat-card"><h3>Рецензии</h3><div class="stat-main">9</div><div class="stat-change">+1 за месяц</div></div>
            </div>
            <div class="stats-grid-2cols">
                <div class="stats-block"><h3>📅 Активность по дням</h3>
                    <div class="activity-chart">
                        <div class="chart-day"><span>Пн</span><div class="chart-bar"><div class="chart-fill" style="width: 75%">75%</div></div></div>
                        <div class="chart-day"><span>Вт</span><div class="chart-bar"><div class="chart-fill" style="width: 60%">60%</div></div></div>
                        <div class="chart-day"><span>Ср</span><div class="chart-bar"><div class="chart-fill" style="width: 85%">85%</div></div></div>
                        <div class="chart-day"><span>Чт</span><div class="chart-bar"><div class="chart-fill" style="width: 45%">45%</div></div></div>
                        <div class="chart-day"><span>Пт</span><div class="chart-bar"><div class="chart-fill" style="width: 90%">90%</div></div></div>
                        <div class="chart-day"><span>Сб</span><div class="chart-bar"><div class="chart-fill" style="width: 70%">70%</div></div></div>
                        <div class="chart-day"><span>Вс</span><div class="chart-bar"><div class="chart-fill" style="width: 55%">55%</div></div></div>
                    </div>
                </div>
                <div class="stats-block"><h3>🎭 Любимые жанры</h3>
                    <div class="genre-list">
                        <div class="genre-item"><span class="genre-name">Драма</span><div class="genre-bar"><div class="genre-fill" style="width: 85%">85%</div></div></div>
                        <div class="genre-item"><span class="genre-name">Фантастика</span><div class="genre-bar"><div class="genre-fill" style="width: 70%">70%</div></div></div>
                        <div class="genre-item"><span class="genre-name">Криминал</span><div class="genre-bar"><div class="genre-fill" style="width: 65%">65%</div></div></div>
                        <div class="genre-item"><span class="genre-name">Боевик</span><div class="genre-bar"><div class="genre-fill" style="width: 50%">50%</div></div></div>
                        <div class="genre-item"><span class="genre-name">Комедия</span><div class="genre-bar"><div class="genre-fill" style="width: 40%">40%</div></div></div>
                    </div>
                </div>
            </div>
            <div class="stats-grid-2cols">
                <div class="stats-block"><h3>⭐ Оценки по годам</h3>
                    <div class="years-list">
                        <div class="year-item"><span class="year-name">2024</span><div class="year-bar"><div class="year-fill" style="width: 88%">8.8</div></div></div>
                        <div class="year-item"><span class="year-name">2023</span><div class="year-bar"><div class="year-fill" style="width: 79%">7.9</div></div></div>
                        <div class="year-item"><span class="year-name">2022</span><div class="year-bar"><div class="year-fill" style="width: 74%">7.4</div></div></div>
                        <div class="year-item"><span class="year-name">2021</span><div class="year-bar"><div class="year-fill" style="width: 82%">8.2</div></div></div>
                        <div class="year-item"><span class="year-name">2020</span><div class="year-bar"><div class="year-fill" style="width: 76%">7.6</div></div></div>
                    </div>
                </div>
                <div class="stats-block"><h3>📈 Общая активность</h3>
                    <div class="activity-chart">
                        <div class="chart-day"><span>1 нед</span><div class="chart-bar"><div class="chart-fill" style="width: 65%">65%</div></div></div>
                        <div class="chart-day"><span>2 нед</span><div class="chart-bar"><div class="chart-fill" style="width: 72%">72%</div></div></div>
                        <div class="chart-day"><span>3 нед</span><div class="chart-bar"><div class="chart-fill" style="width: 58%">58%</div></div></div>
                        <div class="chart-day"><span>4 нед</span><div class="chart-bar"><div class="chart-fill" style="width: 81%">81%</div></div></div>
                    </div>
                </div>
            </div>
        </div>

<div class="watch-room">
    <div class="watch-room-title">🎬 Комната просмотра</div>
    <div class="watch-room-sub">Совместный просмотр с чатом. Видео — VK Video</div>
    
    <div class="watch-room-layout">
        <!-- ЛЕВАЯ КОЛОНКА: ВИДЕО -->
        <div>
            <div class="video-player">
                <!-- ===== ВСТАВКА ВИДЕО ИЗ VK ===== -->
                <iframe src="https://vk.com/video_ext.php?oid=-223664954&id=456239174&hash=3b4c5d6e7f8g9h0i&hd=2" 
                        width="100%" 
                        height="100%" 
                        frameborder="0" 
                        allowfullscreen 
                        allow="autoplay; encrypted-media; fullscreen; picture-in-picture">
                </iframe>
            </div>
            <div class="player-controls">
                <span class="time-display">00:00 / 02:30</span>
            </div>
        </div>
        
        <!-- ПРАВАЯ КОЛОНКА: ЧАТ -->
        <div>
            <div class="chat-panel">
                <div class="chat-header">
                    <h3>💬 Чат</h3>
                    <span>👥 Участники: 8</span>
                </div>
                
                <div class="chat-messages" id="chatMessages">
                    <div class="chat-message">
                        <span class="message-author">Макс:</span>
                        <div class="message-text">Всем привет! Начинаем просмотр 🔥</div>
                    </div>
                    <div class="chat-message">
                        <span class="message-author">Софья:</span>
                        <div class="message-text">Отличный фильм, давно хотела пересмотреть</div>
                    </div>
                    <div class="chat-message">
                        <span class="message-author">Артём:</span>
                        <div class="message-text">Давайте по громче звук!</div>
                    </div>
                </div>
                
                <div class="chat-input-area">
                    <input type="text" class="chat-input" placeholder="Написать сообщение..." id="chatInput">
                    <button class="chat-send" id="sendMessageBtn">Отправить</button>
                </div>
            </div>
            
            <!-- УЧАСТНИКИ -->
            <div class="participants-section">
                <div class="participants-title">👥 Участники комнаты</div>
                <div class="participants-list">
                    <div class="participant participant-host">
                        <span>👑</span> Макс <span class="participant-badge">ведущий</span>
                    </div>
                    <div class="participant">Софья</div>
                    <div class="participant">Артём</div>
                    <div class="participant">Катя</div>
                    <div class="participant">Рома</div>
                    <div class="participant">Лена</div>
                    <div class="participant">Игорь</div>
                    <div class="participant">Таня</div>
                </div>
            </div>
        </div>
    </div>
</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="reviews-feed">
            <div class="reviews-feed-title">📝 Лента рецензий</div>
            <div class="reviews-feed-sub">Автор, ник, дата, текст рецензии и лайки.</div>
            <button class="write-review-btn" id="writeReviewBtn">✍️ Написать рецензию</button>
            <div id="reviewsFeedContainer" class="reviews-feed-grid"></div>
        </div>

        <!-- ========= ПРОФИЛЬ ПОЛЬЗОВАТЕЛЯ ========= -->
        <div class="user-profile">
            <div class="profile-header-large">
                <div class="profile-avatar-large">🎬</div>
                <div class="profile-info-large">
                    <h2>Пользователь • Никнейм</h2>
                    <div class="profile-stats-large">
                        <div class="profile-stat-item">
                            <div class="profile-stat-value">13</div>
                            <div class="profile-stat-label">Рецензии</div>
                        </div>
                        <div class="profile-stat-item">
                            <div class="profile-stat-value">58</div>
                            <div class="profile-stat-label">Просмотры</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="profile-bio">
                Публичная версия профиля: списки и рецензии без настроек.
            </div>

            <div class="profile-lists-title">📂 Его списки</div>
            <div class="lists-grid">
                <div class="list-card">
                    <div class="list-title">«Драмы для вечера»</div>
                    <div class="list-count">12 фильмов</div>
                    <div class="list-desc">Рекомендуемые истории с сильной эмоциональной линией.</div>
                </div>
                <div class="list-card">
                    <div class="list-title">«Лучшие триллеры»</div>
                    <div class="list-count">9 фильмов</div>
                    <div class="list-desc">С напряжением и поворотами — без лишнего шума.</div>
                </div>
            </div>

            <div class="profile-reviews-title">📝 Его рецензии</div>
            <div class="user-reviews-grid">
                <div class="user-review-card">
                    <div class="user-review-header">
                        <span>Никнейм</span>
                        <span class="user-review-rating">⭐ 8.8</span>
                    </div>
                    <div class="user-review-text">Сюжет раскрывается постепенно, а финал действительно удивляет.</div>
                </div>
                <div class="user-review-card">
                    <div class="user-review-header">
                        <span>Никнейм</span>
                        <span class="user-review-rating">⭐ 7.6</span>
                    </div>
                    <div class="user-review-text">Понравилась визуальная подача и темп. Некоторые моменты можно было усилить.</div>
                </div>
            </div>
        </div>

        <footer class="footer">© 2026 CineMate • support@cinemate.ru</footer>
    </main>
</div>

<script>
const catalogMovies = [
    { id: 1, title: "Джанго освобождённый", year: 2012, rating: 8.6, genre: "вестерн", poster: "assets/images/django-unchained.jpg" },
    { id: 2, title: "Хоббит", year: 2013, rating: 8.4, genre: "фэнтези", poster: "assets/images/hobbit.jpg" },
    { id: 3, title: "Легенда", year: 2015, rating: 7.7, genre: "криминал", poster: "assets/images/legend.jpg" },
    { id: 4, title: "Интерстеллар", year: 2014, rating: 8.7, genre: "фантастика", poster: "assets/images/interstellar.jpg" },
    { id: 5, title: "Криминальное чтиво", year: 1994, rating: 8.7, genre: "криминал", poster: "assets/images/pulp-fiction.jpg" },
    { id: 6, title: "Леон", year: 1994, rating: 8.7, genre: "боевик", poster: "assets/images/leon.jpg" }
];

    const reviewsFeedData = [
        { id: 1, username: "Ирина К.", rating: 9, text: "Фильм цепляет атмосферой и неожиданной честностью диалогов. Очень рекомендую к просмотру!", tags: ["Драма"], likes: 24, poster: "https://picsum.photos/id/101/400/600", date: "2 дня назад" },
        { id: 2, username: "Макс", rating: 8, text: "Смотрится на одном дыхании. Много деталей, которые окупаются финалом. Отличная работа оператора.", tags: ["Триллер"], likes: 18, poster: "https://picsum.photos/id/102/400/600", date: "5 дней назад" },
        { id: 3, username: "София", rating: 7, text: "Не идеал, но сильные сцены и уверенная режиссура — точно рекомендую. Жду продолжения!", tags: ["Продолжение"], likes: 12, poster: "https://picsum.photos/id/103/400/600", date: "1 неделю назад" }
    ];

    function escapeHtml(str) {
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    function renderCatalog() {
        const searchVal = document.getElementById('catalogSearch')?.value.toLowerCase() || '';
        const genreVal = document.getElementById('genreSelect')?.value || 'all';
        const ratingVal = document.getElementById('ratingSelect')?.value || 'all';
        let filtered = [...catalogMovies];
        if (searchVal) filtered = filtered.filter(m => m.title.toLowerCase().includes(searchVal));
        if (genreVal !== 'all') filtered = filtered.filter(m => m.genre === genreVal);
        if (ratingVal !== 'all') {
            const minRating = parseInt(ratingVal);
            filtered = filtered.filter(m => m.rating >= minRating);
        }
        const container = document.getElementById('catalogGrid');
        if (!container) return;
        if (filtered.length === 0) {
            container.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:50px; background:#0f111a; border-radius:36px;">🎞️ Фильмов не найдено. Сбросьте фильтры.</div>`;
            return;
        }
        container.innerHTML = filtered.map(movie => `
            <div class="catalog-card" data-id="${movie.id}">
                <img src="${movie.poster}" alt="${movie.title}" loading="lazy" onerror="this.src='https://picsum.photos/400/600?random=${movie.id}'">
                <div class="catalog-info">
                    <h3>${escapeHtml(movie.title)}</h3>
                    <p>${movie.year} • ${movie.rating.toFixed(1)} ⭐</p>
                    <p style="font-size:12px; color:#aaa; margin-top:4px;">${movie.genre}</p>
                </div>
            </div>
        `).join('');
        document.querySelectorAll('.catalog-card').forEach(card => {
            card.addEventListener('click', () => {
                const id = parseInt(card.getAttribute('data-id'));
                const movie = catalogMovies.find(m => m.id === id);
                if (movie) alert(`🎬 ${movie.title} (${movie.year})\n⭐ Рейтинг: ${movie.rating}\n🎭 Жанр: ${movie.genre}`);
            });
        });
    }

    function bindCatalogFilters() {
        const search = document.getElementById('catalogSearch');
        const genre = document.getElementById('genreSelect');
        const rating = document.getElementById('ratingSelect');
        if (search) search.addEventListener('input', () => renderCatalog());
        if (genre) genre.addEventListener('change', () => renderCatalog());
        if (rating) rating.addEventListener('change', () => renderCatalog());
    }

    function renderReviewsFeed() {
        const container = document.getElementById('reviewsFeedContainer');
        if (!container) return;
        container.innerHTML = reviewsFeedData.map(review => `
            <div class="review-card-new">
                <div class="review-username">${escapeHtml(review.username)}</div>
                <div class="review-big-poster">
                    <img src="${review.poster}" alt="Постер фильма" loading="lazy">
                </div>
                <div class="review-comment">${escapeHtml(review.text)}</div>
                <div class="review-footer">
                    <div class="review-rating-badge">⭐ ${review.rating}/10</div>
                    <div class="review-tags">
                        ${review.tags.map(tag => `<span class="review-tag-small">#${escapeHtml(tag)}</span>`).join('')}
                    </div>
                    <div class="review-likes" data-id="${review.id}">
                        ❤️ <span class="like-count">${review.likes}</span>
                    </div>
                </div>
            </div>
        `).join('');
        document.querySelectorAll('.review-likes').forEach(likeBtn => {
            likeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const id = parseInt(likeBtn.dataset.id);
                const review = reviewsFeedData.find(r => r.id === id);
                if (review) {
                    review.likes++;
                    const likeSpan = likeBtn.querySelector('.like-count');
                    if (likeSpan) likeSpan.textContent = review.likes;
                    likeBtn.style.transform = 'scale(1.1)';
                    setTimeout(() => { likeBtn.style.transform = ''; }, 200);
                }
            });
        });
    }

    function initChat() {
        const sendBtn = document.getElementById('sendMessageBtn');
        const chatInput = document.getElementById('chatInput');
        const chatMessages = document.getElementById('chatMessages');
        function addMessage(text) {
            if (!text.trim()) return;
            const messageDiv = document.createElement('div');
            messageDiv.className = 'chat-message';
            messageDiv.innerHTML = `<span class="message-author">Вы:</span><div class="message-text">${escapeHtml(text)}</div>`;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        if (sendBtn) sendBtn.addEventListener('click', () => { addMessage(chatInput.value); chatInput.value = ''; });
        if (chatInput) chatInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') { addMessage(chatInput.value); chatInput.value = ''; } });
    }

    document.querySelectorAll('.movie-card').forEach(card => card.addEventListener('click', () => alert('Открыть страницу фильма')));
    document.querySelectorAll('.poster-btn').forEach(btn => btn.addEventListener('click', () => alert('Действие с фильмом')));
    const registerBtn = document.querySelector('.register-btn');
    if (registerBtn) registerBtn.addEventListener('click', () => alert('Регистрация'));
    const editProfileBtn = document.querySelector('.edit-profile-btn');
    if (editProfileBtn) editProfileBtn.addEventListener('click', () => alert('Редактирование профиля'));
    const loginLink = document.querySelector('.register-link');
    if (loginLink) loginLink.addEventListener('click', (e) => { e.preventDefault(); alert('Переход на страницу входа'); });
    const writeReviewBtn = document.getElementById('writeReviewBtn');
    if (writeReviewBtn) writeReviewBtn.addEventListener('click', () => alert('Форма написания рецензии'));

    const globalSearchInput = document.getElementById('globalSearch');
    if (globalSearchInput) {
        globalSearchInput.addEventListener('input', (e) => {
            const val = e.target.value.toLowerCase();
            if (val.length > 2) {
                const found = catalogMovies.filter(m => m.title.toLowerCase().includes(val));
                if (found.length) alert(`Найдено в каталоге: ${found.map(f => f.title).join(', ')}`);
            }
        });
    }

    renderCatalog();
    bindCatalogFilters();
    initChat();
    renderReviewsFeed();
    
</script>
<input type="text" id="searchInput" placeholder="Поиск фильма">

<button onclick="search()">
    Найти
</button>

<div id="results"></div>
<script src="js/app.js"></script>
<script>
// Отключаем все onclick у карточек на главной
document.addEventListener('DOMContentLoaded', function() {
    // Находим все карточки фильмов
    const cards = document.querySelectorAll('.movie-card');
    
    cards.forEach(card => {
        // Удаляем атрибут onclick
        card.removeAttribute('onclick');
        // Меняем курсор
        card.style.cursor = 'default';
        // Отключаем клик через CSS
        card.style.pointerEvents = 'none';
    });
    
    // Также отключаем для catalog-card (если есть на главной)
    const catalogCards = document.querySelectorAll('.catalog-card');
    catalogCards.forEach(card => {
        card.removeAttribute('onclick');
        card.style.cursor = 'default';
        card.style.pointerEvents = 'none';
    });
});
</script>
</body>
</html>