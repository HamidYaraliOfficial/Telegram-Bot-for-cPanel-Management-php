# Telegram Bot for cPanel Management

## English

### Overview
This project is a Telegram bot designed to interact with cPanel's API, allowing users to manage web hosting tasks directly from Telegram. The bot supports functionalities such as creating and deleting databases, deploying web projects, setting up Telegram bots, managing cron jobs, and deleting project folders. It is built using PHP and integrates with the Telegram Bot API and cPanel API for seamless hosting management.

### Features
- **Web Deployment**: Upload and deploy web projects (ZIP, HTML, or PHP files) to a specified cPanel hosting directory.
- **Bot Deployment**: Deploy Telegram bots by uploading source code (ZIP or PHP) and setting up webhooks.
- **Database Management**: Create and delete MySQL databases and manage associated users and privileges.
- **Cron Jobs**: Set up cron jobs for scheduled PHP script execution with customizable intervals.
- **Project Management**: Delete project folders from the server.
- **Multilingual Support**: Interact with the bot in English, Persian, and Chinese.

### Prerequisites
- A cPanel account with API access.
- A Telegram bot token obtained from BotFather.
- PHP environment with cURL and ZipArchive extensions enabled.
- A hosting server with write permissions for the bot to create directories and files.

### Setup
1. Configure the bot by updating the configuration variables in the PHP script:
   - `$cpanel_user`: Your cPanel username.
   - `$cpanel_pass`: Your cPanel password.
   - `$cpanel_host`: Your hosting provider's cPanel address.
   - `$ALLOWED_USER_ID`: Telegram user ID of the bot admin.
   - `$TOKEN`: Telegram bot token.
   - `$DOMAIN`: Base domain and folder path for deployed projects.
2. Upload the PHP script to your server in a directory accessible via a public URL.
3. Set up a Telegram webhook pointing to the script's URL using the Telegram Bot API.
4. Ensure the `state` and `u` directories are created with appropriate write permissions.

### Usage
1. Start the bot by sending the `/start` command in Telegram.
2. Choose from the provided options (Web, Bot, Create Database, Delete Database, Delete Project, Cron Job).
3. Follow the bot's prompts to upload files, enter tokens, or provide other required inputs.
4. The bot will process your requests and provide feedback, such as deployment links or database details.

### Notes
- Only the authorized user (specified by `$ALLOWED_USER_ID`) can interact with the bot.
- The bot supports ZIP files for bulk uploads, which are automatically extracted on the server.
- Ensure your hosting environment supports HTTPS for secure cPanel API communication.
- Created by: [HamidYaraliOfficial](https://github.com/HamidYaraliOfficial)

---

## فارسی

### مرور کلی
این پروژه یک ربات تلگرامی است که برای تعامل با API سی‌پنل طراحی شده و به کاربران امکان می‌دهد وظایف مدیریت هاستینگ را مستقیماً از طریق تلگرام انجام دهند. این ربات قابلیت‌هایی مانند ساخت و حذف دیتابیس، استقرار پروژه‌های وب، راه‌اندازی ربات‌های تلگرامی، مدیریت کرون جاب‌ها و حذف پوشه‌های پروژه را پشتیبانی می‌کند. این ربات با استفاده از PHP ساخته شده و با API تلگرام و سی‌پنل ادغام شده است.

### ویژگی‌ها
- **استقرار وب**: آپلود و استقرار پروژه‌های وب (فایل‌های ZIP، HTML یا PHP) در دایرکتوری مشخص شده در هاستینگ سی‌پنل.
- **استقرار ربات**: استقرار ربات‌های تلگرامی با آپلود کد منبع (ZIP یا PHP) و تنظیم وب‌هوک.
- **مدیریت دیتابیس**: ساخت و حذف دیتابیس‌های MySQL و مدیریت کاربران و دسترسی‌های مرتبط.
- **کرون جاب‌ها**: تنظیم کرون جاب برای اجرای برنامه‌ریزی‌شده اسکریپت‌های PHP با فواصل زمانی قابل تنظیم.
- **مدیریت پروژه**: حذف پوشه‌های پروژه از سرور.
- **پشتیبانی چندزبانه**: تعامل با ربات به زبان‌های انگلیسی، فارسی و چینی.

### پیش‌نیازها
- حساب سی‌پنل با دسترسی به API.
- توکن ربات تلگرامی که از BotFather دریافت شده است.
- محیط PHP با افزونه‌های cURL و ZipArchive فعال.
- سرور هاستینگ با مجوزهای نوشتن برای ایجاد دایرکتوری‌ها و فایل‌ها توسط ربات.

### راه‌اندازی
1. ربات را با به‌روزرسانی متغیرهای پیکربندی در اسکریپت PHP تنظیم کنید:
   - `$cpanel_user`: نام کاربری سی‌پنل شما.
   - `$cpanel_pass`: رمز عبور سی‌پنل شما.
   - `$cpanel_host`: آدرس سی‌پنل ارائه‌دهنده هاستینگ شما.
   - `$ALLOWED_USER_ID`: آیدی کاربر تلگرامی ادمین ربات.
   - `$TOKEN`: توکن ربات تلگرام.
   - `$DOMAIN`: دامنه پایه و مسیر پوشه برای پروژه‌های مستقر شده.
2. اسکریپت PHP را در دایرکتوری‌ای در سرور که از طریق URL عمومی قابل دسترسی است آپلود کنید.
3. وب‌هوک تلگرام را با استفاده از API ربات تلگرام به URL اسکریپت تنظیم کنید.
4. اطمینان حاصل کنید که دایرکتوری‌های `state` و `u` با مجوزهای نوشتن مناسب ایجاد شده‌اند.

### استفاده
1. ربات را با ارسال دستور `/start` در تلگرام شروع کنید.
2. از بین گزینه‌های ارائه‌شده (وب، ربات، ساخت دیتابیس، حذف دیتابیس، حذف پروژه، کرون جاب) انتخاب کنید.
3. دستورات ربات را برای آپلود فایل‌ها، وارد کردن توکن یا ارائه ورودی‌های مورد نیاز دنبال کنید.
4. ربات درخواست‌های شما را پردازش کرده و بازخوردهایی مانند لینک‌های استقرار یا جزئیات دیتابیس ارائه می‌دهد.

### نکات
- فقط کاربر مجاز (مشخص شده توسط `$ALLOWED_USER_ID`) می‌تواند با ربات تعامل کند.
- ربات از فایل‌های ZIP برای آپلودهای گروهی پشتیبانی می‌کند که به‌صورت خودکار در سرور استخراج می‌شوند.
- اطمینان حاصل کنید که محیط هاستینگ شما از HTTPS برای ارتباط امن با API سی‌پنل پشتیبانی می‌کند.
- ساخته شده توسط: [HamidYaraliOfficial](https://github.com/HamidYaraliOfficial)

---

## 中文

### 概述
该项目是一个Telegram机器人，旨在与cPanel的API交互，允许用户直接通过Telegram管理网络托管任务。该机器人支持创建和删除数据库、部署Web项目、设置Telegram机器人、管理定时任务（Cron Jobs）以及删除项目文件夹等功能。它使用PHP构建，并与Telegram Bot API和cPanel API集成，以实现无缝的托管管理。

### 功能
- **Web部署**：将Web项目（ZIP、HTML或PHP文件）上传并部署到指定的cPanel托管目录。
- **机器人部署**：通过上传源代码（ZIP或PHP）并设置Webhook来部署Telegram机器人。
- **数据库管理**：创建和删除MySQL数据库，并管理相关的用户和权限。
- **定时任务**：为计划执行的PHP脚本设置定时任务，并可自定义执行间隔。
- **项目管理**：从服务器中删除项目文件夹。
- **多语言支持**：支持用英语、波斯语和中文与机器人交互。

### 前提条件
- 具有API访问权限的cPanel账户。
- 从BotFather获取的Telegram机器人令牌。
- 启用了cURL和ZipArchive扩展的PHP环境。
- 具有写权限的托管服务器，以便机器人创建目录和文件。

### 设置
1. 通过更新PHP脚本中的配置变量来配置机器人：
   - `$cpanel_user`：您的cPanel用户名。
   - `$cpanel_pass`：您的cPanel密码。
   - `$cpanel_host`：您的托管服务提供商的cPanel地址。
   - `$ALLOWED_USER_ID`：机器人管理员的Telegram用户ID。
   - `$TOKEN`：Telegram机器人令牌。
   - `$DOMAIN`：部署项目的基础域名和文件夹路径。
2. 将PHP脚本上传到服务器上可以通过公共URL访问的目录中。
3. 使用Telegram Bot API设置指向脚本URL的Telegram Webhook。
4. 确保已创建`state`和`u`目录，并具有适当的写权限。

### 使用方法
1. 在Telegram中发送`/start`命令以启动机器人。
2. 从提供的选项中选择（Web、机器人、创建数据库、删除数据库、删除项目、定时任务）。
3. 按照机器人的提示上传文件、输入令牌或提供其他所需输入。
4. 机器人将处理您的请求并提供反馈，例如部署链接或数据库详细信息。

### 注意事项
- 只有授权用户（由`$ALLOWED_USER_ID`指定）可以与机器人交互。
- 机器人支持ZIP文件用于批量上传，这些文件会在服务器上自动解压。
- 确保您的托管环境支持HTTPS，以确保与cPanel API的安全通信。
- 作者：[HamidYaraliOfficial](https://github.com/HamidYaraliOfficial)