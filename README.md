# 📝 메모각(メモガク) – Laravel Notepad　Project

🇯🇵 Laravelを用いて、CRUD・分類・デザイン変更機能を備えたメモ帳アプリを開発。素のPHPで学んだ知識をもとに、フレームワークによる構造整理を理解することを目的とした。

🇬🇧 A memo application built with Laravel featuring CRUD, categorization, and customizable design. The goal is to understand structured backend architecture based on plain PHP knowledge.

🇰🇷 Laravel를 사용하여 CRUD, 분류, 디자인 기능을 포함한 메모 앱을 개발하였다. 순수 PHP를 기반으로 구조화된 백엔드 설계를 이해하는 것이 목적이다。

---

# 🎯 プロジェクト目的 / Project Purpose / 프로젝트 목적

🇯🇵 Laravelを使い、PHPの処理がどのように整理されるかを理解する。

🇬🇧 Understand how Laravel organizes backend logic compared to plain PHP.

🇰🇷 Laravel를 통해 PHP 로직이 어떻게 구조화되는지 이해한다。

---

# 🧠 システム構造 / System Architecture / 시스템 구조

```text
Route
  ↓
Controller
  ↓
Model
  ↓
Database
  ↓
View
```

🇯🇵 各層の役割

🇬🇧 Layer responsibilities

🇰🇷 레이어 역할

| Layer      | 日本語       | English              | 한국어        |
| ---------- | --------- | -------------------- | ---------- |
| Route      | URLと処理の接続 | Routes requests      | URL과 처리 연결 |
| Controller | リクエスト処理   | Handles request      | 요청 처리      |
| Model      | DBとの連携    | Database interaction | DB 연결      |
| Database   | データ保存     | Data storage         | 데이터 저장     |
| View       | 画面表示      | UI rendering         | 화면 출력      |

---

# ✨ 主な機能 / Features / 주요 기능

| 日本語    | English         | 한국어      |
| ------ | --------------- | -------- |
| メモ一覧表示 | View notes      | 메모 목록 조회 |
| 新規作成   | Create note     | 메모 생성    |
| 編集     | Edit note       | 메모 수정    |
| 削除     | Delete note     | 메모 삭제    |
| デザイン変更 | Change style    | 스타일 변경   |
| 分類機能   | Label notes     | 라벨 분류    |
| 絞り込み   | Filter by label | 라벨 필터    |

---

# 💡 設計方針 / Design Concept / 설계 방침

🇯🇵 個人用アプリとして設計し、認証機能はあえて実装していない。構造理解に集中するためである。

🇬🇧 Designed as a personal tool without authentication to focus on understanding architecture.

🇰🇷 개인용 앱으로 설계하였으며, 구조 이해에 집중하기 위해 인증 기능은 포함하지 않았다。

---

# 📚 使用技術 / Tech Stack / 사용 기술

| 技術          | 内容                    |
| ----------- | --------------------- |
| Framework   | Laravel 12            |
| Language    | PHP                   |
| Database    | MySQL                 |
| View        | Blade                 |
| CSS         | Tailwind CSS          |
| Build Tool  | Vite                  |
| Environment | Docker / Laravel Sail |

---

# 📡 処理フロー / Flow / 흐름

```text
Form Input
   ↓
Route
   ↓
Controller
   ↓
Model
   ↓
Database
   ↓
View
```

🇯🇵 フォーム入力からデータ保存・画面反映までの流れを示す。

🇬🇧 Shows the flow from user input to database storage and UI rendering.

🇰🇷 사용자 입력부터 DB 저장 및 화면 출력까지의 흐름을 나타낸다。

---

# 🚀 工夫した点 / Highlights / 특징

🇯🇵 機能を増やしすぎず、構造理解を優先した設計にした。実用性も考え、分類・デザイン機能を追加した。

🇬🇧 Focused on clean architecture rather than adding too many features, while keeping practical usability with labels and styles.

🇰🇷 기능을 과도하게 추가하지 않고 구조 이해를 우선했으며, 라벨과 스타일 기능으로 실용성을 높였다。

---

# 😥 課題と学び / Challenges & Learning / 어려웠던 점

🇯🇵 ControllerとModelの役割分担や、migrationの扱いに苦労したが、処理を分ける重要性を理解できた。

🇬🇧 Faced challenges in understanding layer responsibilities and migrations, but learned the importance of separation of concerns.

🇰🇷 Controller와 Model의 역할 분리 및 migration 이해가 어려웠지만, 역할 분리의 중요성을 배웠다。

---

# 🔗 Omamoriとの関係 / Relation / 연관성

```text
Laravel
Route → Controller → Model

Omamori
Router → Controller → Service → Repository
```

🇯🇵 Laravelで理解した構造はOmamoriプロジェクトにも応用できた。

🇬🇧 The structure learned in Laravel is directly applicable to the Omamori project.

🇰🇷 Laravel에서 이해한 구조는 Omamori 프로젝트에도 적용할 수 있었다。

---

# 🌱 今後の改善 / Future Work / 향후 개선

🇯🇵 JWT認証の追加、API化、UI改善を行う予定。

🇬🇧 Plan to add JWT authentication, API separation, and UI improvements.

🇰🇷 JWT 인증 추가, API 분리, UI 개선을 진행할 예정이다。

---

# 📌 まとめ / Summary / 요약

🇯🇵 Laravelでメモ帳アプリを開発し、CRUD・分類・デザイン機能を通してフレームワークの構造を理解した。

🇬🇧 Built a memo app with Laravel to understand backend architecture through CRUD and design features.

🇰🇷 Laravel로 메모 앱을 구현하며 CRUD와 구조 설계를 이해하였다。

---

## 📚 Framework

This project is built with Laravel.
