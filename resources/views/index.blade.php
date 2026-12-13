<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LARAVEL INFINITYFREE</title>
    <link rel="icon"
        href="https://raw.githubusercontent.com/SAWARATSUKI/KawaiiLogos/refs/heads/main/Laravel/LaravelTransparent.png"
        type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        secondary: '#F9332A',
                    },
                },
            },
            plugins: [
                function({
                    addBase,
                    theme
                }) {
                    addBase({
                        '::-webkit-scrollbar': {
                            width: '12px',
                        },
                        '::-webkit-scrollbar-track': {
                            background: '#1B222A',
                        },
                        '::-webkit-scrollbar-thumb': {
                            background: '#15181D',
                            borderRadius: '3px',
                        },
                        '::-webkit-scrollbar-corner': {
                            background: '#1B222A',
                        },
                    });
                },
            ],
        }
    </script>
    <style>
        * {
            font-family: 'Google Sans', ui-sans-serif, system-ui, sans-serif;
            font-weight: 700;
            color: white;
        }

        /* Keep code readable: monospace font for code blocks and inline code */
        code,
        pre {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
    </style>
</head>

<body class="font-sans text-gray-800 min-h-screen bg-[#1B222A]">
    <div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
        <header class="shadow-md rounded-lg p-6 mb-4 bg-[#15181D] flex flex-col justify-center items-center">
            <img src="https://raw.githubusercontent.com/SAWARATSUKI/KawaiiLogos/refs/heads/main/Laravel/LaravelTransparent.png"
                class="w-40" alt="Laravel logo">
            <h1 class="text-3xl font-bold text-center text-secondary mt-4">Laravel on InfinityFree</h1>
        </header>

        <main class="space-y-5">

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">RESPONSE HEADERS</h2>
                <pre class="p-0 rounded-md text-sm overflow-x-auto">
@foreach (headers_list() as $header)
{{ $header }}
@endforeach
</pre>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">CLONE REPOSITORY</h2>
                <p class="mb-4">Run these commands on your local machine:</p>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-2">
                    <li><code class="bg-[#1C232B] px-1 rounded">git clone
                            https://github.com/RevanSP/LARAVEL-INFINITYFREE-EXAMPLE.git</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">cd LARAVEL-VERCEL-EXAMPLE</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">composer install</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">cp .env.example .env</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">php artisan key:generate</code></li>
                </ol>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">1. CREATE AN INFINITYFREE ACCOUNT</h2>
                <p class="mb-4">
                    InfinityFree is a free PHP + MySQL hosting service. It is great for testing and demo projects,
                    but it is not meant for serious production workloads.
                </p>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-3">
                    <li>
                        Register at <a href="https://dash.infinityfree.com/register"
                            class="text-secondary underline">https://dash.infinityfree.com/register</a> and verify
                        your email address.
                    </li>
                    <li>
                        Open <a href="https://dash.infinityfree.com/accounts"
                            class="text-secondary underline">https://dash.infinityfree.com/accounts</a> and click
                        the button to create a new account, which takes you to
                        <a href="https://dash.infinityfree.com/accounts/create"
                            class="text-secondary underline">https://dash.infinityfree.com/accounts/create</a>.
                    </li>
                    <li>
                        Choose the free hosting plan at
                        <a href="https://dash.infinityfree.com/accounts/create/free"
                            class="text-secondary underline">https://dash.infinityfree.com/accounts/create/free</a>.
                        Here you create your <strong>subdomain</strong> (pick a name and a domain extension), then
                        finish creating the hosting account.
                    </li>
                    <li>
                        Go back to <a href="https://dash.infinityfree.com/accounts"
                            class="text-secondary underline">https://dash.infinityfree.com/accounts</a> and click the
                        subdomain you just created. The new account can take a few minutes to become active.
                    </li>
                </ol>
                <p class="mb-4">From this account page you will use two sections:</p>
                <ul class="list-disc pl-6 text-white mb-4 space-y-1">
                    <li><strong>Files &gt; File Manager</strong>: to deploy your website.</li>
                    <li><strong>MySQL Databases</strong>: to create and configure your database.</li>
                </ul>
                <p>
                    Also check the PHP version in your account's control panel. It must match what your Laravel
                    version requires (Laravel 11 and newer need PHP 8.2 or higher).
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">2. CREATE THE MYSQL DATABASE</h2>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-3">
                    <li>Open the <strong>MySQL Databases</strong> section of your hosting account.</li>
                    <li>Enter a database name and click <strong>Create Database</strong>. InfinityFree adds its own
                        prefix to the name (for example <code
                            class="bg-[#1C232B] px-1 rounded">if0_12345678_mydb</code>).</li>
                    <li>
                        Note down these values, you will need them for your <code
                            class="bg-[#1C232B] px-1 rounded">.env</code> file:
                        <ul class="list-disc pl-6 mt-2 space-y-1">
                            <li><strong>Hostname</strong>, which looks like <code
                                    class="bg-[#1C232B] px-1 rounded">sqlXXX.infinityfree.com</code> (it is <u>not</u>
                                <code class="bg-[#1C232B] px-1 rounded">localhost</code>)
                            </li>
                            <li><strong>Port</strong>, normally <code class="bg-[#1C232B] px-1 rounded">3306</code></li>
                            <li><strong>Database name</strong> (with the prefix)</li>
                            <li><strong>Username</strong>, which looks like <code
                                    class="bg-[#1C232B] px-1 rounded">if0_12345678</code></li>
                            <li><strong>Password</strong>, which is your hosting account password</li>
                        </ul>
                    </li>
                </ol>
                <p>
                    Free hosting does not allow remote MySQL connections. The database only works from your hosted
                    site, so you cannot connect to it from your local machine.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">3. PREPARE YOUR PROJECT (LOCAL)</h2>
                <p class="mb-4">
                    InfinityFree has no SSH, Composer, or <code class="bg-[#1C232B] px-1 rounded">php artisan</code>
                    access, so everything must be ready before you upload. Run these commands locally:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code># Install production dependencies (the vendor folder must be uploaded too)
composer install --no-dev --optimize-autoloader

# Build frontend assets, if your project uses Vite
npm install
npm run build

# Clear cached files that contain local paths
php artisan config:clear
php artisan route:clear
php artisan view:clear</code></pre>
                <p class="mb-4">
                    Then compress the <strong>contents</strong> of the project folder into a <code
                        class="bg-[#1C232B] px-1 rounded">.zip</code>
                    file. The folders <code class="bg-[#1C232B] px-1 rounded">app</code>,
                    <code class="bg-[#1C232B] px-1 rounded">public</code>,
                    <code class="bg-[#1C232B] px-1 rounded">vendor</code>,
                    <code class="bg-[#1C232B] px-1 rounded">artisan</code> and so on must sit at the root of the zip,
                    not inside an extra parent folder.
                </p>
                <ul class="list-disc pl-6 text-white mb-4 space-y-1">
                    <li>Exclude <code class="bg-[#1C232B] px-1 rounded">node_modules</code>, <code
                            class="bg-[#1C232B] px-1 rounded">.git</code>, and your local <code
                            class="bg-[#1C232B] px-1 rounded">.env</code> (you will create a production one on the
                        server).</li>
                    <li>Make sure <code class="bg-[#1C232B] px-1 rounded">public/.htaccess</code> (Laravel's default) is
                        included.</li>
                    <li>Make sure the files in <code class="bg-[#1C232B] px-1 rounded">bootstrap/cache</code> (such as
                        <code class="bg-[#1C232B] px-1 rounded">config.php</code>) are removed, or the server will use
                        your local settings.
                    </li>
                </ul>
                <p class="mb-2">Example command on Linux/macOS:</p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto"><code>zip -r project.zip . -x "node_modules/*" ".git/*" ".env" "tests/*"</code></pre>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">4. CREATE THE .htaccess FILE</h2>
                <p class="mb-4">
                    In <strong>File Manager</strong>, open the <code class="bg-[#1C232B] px-1 rounded">htdocs</code>
                    folder. This is where your website goes. Delete the default placeholder files (such as
                    <code class="bg-[#1C232B] px-1 rounded">index.html</code>), then create a file named
                    <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> directly inside
                    <code class="bg-[#1C232B] px-1 rounded">htdocs</code> with this content:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>&lt;IfModule mod_mime.c&gt;
    AddType application/javascript .js
    AddType application/manifest+json .webmanifest
&lt;/IfModule&gt;

&lt;IfModule mod_headers.c&gt;
    &lt;FilesMatch "^service-worker\.js$"&gt;
        Header set Cache-Control "no-cache, no-store, must-revalidate"
        Header set Service-Worker-Allowed "/"
    &lt;/FilesMatch&gt;
&lt;/IfModule&gt;

&lt;IfModule mod_rewrite.c&gt;
    RewriteEngine On

    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteCond %{HTTP:X-Forwarded-Proto} !https
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Serve uploaded files from storage/app/public (replaces php artisan storage:link)
    RewriteRule ^storage/(.*)$ /storage/app/public/$1 [END]

    # Send every other request to the Laravel public folder
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule (.*) /public/$1 [L]
&lt;/IfModule&gt;

&lt;IfModule mod_deflate.c&gt;
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE text/javascript
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/json
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE image/svg+xml
&lt;/IfModule&gt;</code></pre>
                <p class="mb-2">What this file does:</p>
                <ul class="list-disc pl-6 text-white space-y-1">
                    <li>The whole Laravel project lives inside <code class="bg-[#1C232B] px-1 rounded">htdocs</code>, so
                        the rewrite rules send every request to the <code
                            class="bg-[#1C232B] px-1 rounded">public</code> folder. This also keeps files like <code
                            class="bg-[#1C232B] px-1 rounded">.env</code> from being reachable in the browser.</li>
                    <li>The extra <code class="bg-[#1C232B] px-1 rounded">RewriteCond</code> line stops the rule from
                        rewriting <code class="bg-[#1C232B] px-1 rounded">/public/...</code> again and again.</li>
                    <li>The <code class="bg-[#1C232B] px-1 rounded">storage</code> rule works because free hosting
                        cannot create symlinks.</li>
                    <li>HTTPS is forced. On a custom domain, install the free SSL certificate first, otherwise your site
                        will not load.</li>
                    <li>The service worker and manifest rules are only needed if your app is a PWA. They are harmless
                        otherwise.</li>
                </ul>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">5. UPLOAD YOUR WEBSITE</h2>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-2">
                    <li>In <strong>File Manager</strong>, make sure you are inside <code
                            class="bg-[#1C232B] px-1 rounded">htdocs</code>.</li>
                    <li>Click the <strong>Upload</strong> button in the navbar.</li>
                    <li>Choose the <strong>ZIP &amp; extract</strong> type.</li>
                    <li>Select your project <code class="bg-[#1C232B] px-1 rounded">.zip</code> file (see step 3) and
                        click <strong>Upload files</strong>.</li>
                    <li>When the upload finishes, check that <code class="bg-[#1C232B] px-1 rounded">htdocs</code>
                        contains <code class="bg-[#1C232B] px-1 rounded">app</code>, <code
                            class="bg-[#1C232B] px-1 rounded">public</code>, <code
                            class="bg-[#1C232B] px-1 rounded">vendor</code>, <code
                            class="bg-[#1C232B] px-1 rounded">artisan</code> and the other project files, and that
                        <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> from step 4 is still there.
                    </li>
                </ol>
                <p>
                    The online file manager has an upload size limit. If your zip is too large, upload it through
                    FTP (for example with FileZilla) using the FTP details from your account page.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">6. CREATE AND CONFIGURE THE .env FILE</h2>
                <p class="mb-4">
                    Create a new file named <code class="bg-[#1C232B] px-1 rounded">.env</code> inside
                    <code class="bg-[#1C232B] px-1 rounded">htdocs</code> (the same folder as
                    <code class="bg-[#1C232B] px-1 rounded">artisan</code>) and fill it in:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>APP_NAME=Laravel
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-subdomain.example.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync</code></pre>
                <h3 class="text-xl mb-2 text-secondary">Database values</h3>
                <p class="mb-4">
                    Copy <code class="bg-[#1C232B] px-1 rounded">DB_HOST</code>,
                    <code class="bg-[#1C232B] px-1 rounded">DB_PORT</code>,
                    <code class="bg-[#1C232B] px-1 rounded">DB_DATABASE</code>,
                    <code class="bg-[#1C232B] px-1 rounded">DB_USERNAME</code> and
                    <code class="bg-[#1C232B] px-1 rounded">DB_PASSWORD</code> from the
                    <strong>MySQL Databases</strong> section (step 2).
                </p>
                <h3 class="text-xl mb-2 text-secondary">APP_KEY</h3>
                <p class="mb-2">
                    Generate the key on your local machine, then paste the value into the production
                    <code class="bg-[#1C232B] px-1 rounded">.env</code>. You can either run
                    <code class="bg-[#1C232B] px-1 rounded">php artisan key:generate</code> and copy
                    <code class="bg-[#1C232B] px-1 rounded">APP_KEY</code> from your local
                    <code class="bg-[#1C232B] px-1 rounded">.env</code>, or print a key without changing any file:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>php artisan key:generate --show</code></pre>
                <p class="mb-4">
                    Paste the full value, including the <code class="bg-[#1C232B] px-1 rounded">base64:</code> prefix:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx=</code></pre>
                <p>
                    Keep <code class="bg-[#1C232B] px-1 rounded">APP_DEBUG=false</code> on a live site. Only turn it
                    on briefly while you are debugging an error.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">7. IMPORT YOUR DATABASE</h2>
                <p class="mb-4">
                    You cannot run <code class="bg-[#1C232B] px-1 rounded">php artisan migrate</code> on the server,
                    so import your tables manually:
                </p>
                <ol class="list-decimal pl-6 text-white space-y-2">
                    <li>Export your local database as a <code class="bg-[#1C232B] px-1 rounded">.sql</code> file (for
                        example from local phpMyAdmin, after running your migrations and seeders).</li>
                    <li>Open phpMyAdmin from the <strong>MySQL Databases</strong> section of your account.</li>
                    <li>Select your database, open the <strong>Import</strong> tab, and upload the <code
                            class="bg-[#1C232B] px-1 rounded">.sql</code> file.</li>
                </ol>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">8. OPEN YOUR WEBSITE</h2>
                <p>
                    Once the <code class="bg-[#1C232B] px-1 rounded">.env</code> file is filled in, open your
                    subdomain in the browser. Your Laravel website is now live.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">DATABASE STATUS</h2>
                @if (isset($status))
                    @if (str_contains($status, 'successfully'))
                        <p class="text-green-500">{{ $status }}</p>
                        <p class="text-blue-500"><strong>MySQL Version:</strong> {{ $version ?? '-' }}</p>
                        <p class="text-blue-500"><strong>Host:</strong> {{ $host ?? '-' }}</p>
                        <p class="text-blue-500 mb-4"><strong>Database Name:</strong> {{ $database ?? '-' }}</p>
                    @else
                        <p class="text-red-500">{{ $status }}</p>
                        @if (isset($errorDetails))
                            <p class="text-red-500 mb-4"><strong>Error Details:</strong> {{ $errorDetails }}</p>
                        @endif
                    @endif
                @else
                    <p class="mb-4">Checking connection...</p>
                @endif
                <p class="mb-4">
                    The status above is either "Connected successfully!" or "Connection failed!". As mentioned
                    earlier, free hosting is not suitable for production use, but it is perfect for testing or
                    demo projects.
                </p>
                <p class="mb-4">
                    If you need file storage, you can use the free tier of a service such as Cloudinary, or store
                    uploads in <code class="bg-[#1C232B] px-1 rounded">storage/app/public</code> (served through the
                    <code class="bg-[#1C232B] px-1 rounded">/storage</code> rule above). Converting each uploaded
                    file to base64 in your CRUD controller also works, but it is not recommended.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">TROUBLESHOOTING</h2>
                <ul class="list-disc pl-6 text-white space-y-3">
                    <li>
                        <strong>500 Server Error:</strong> check <code
                            class="bg-[#1C232B] px-1 rounded">storage/logs/laravel.log</code>.
                        Common causes are a missing <code class="bg-[#1C232B] px-1 rounded">vendor</code> folder, an
                        empty
                        <code class="bg-[#1C232B] px-1 rounded">APP_KEY</code>, a PHP version that is too old, or
                        leftover cached files in
                        <code class="bg-[#1C232B] px-1 rounded">bootstrap/cache</code>.
                    </li>
                    <li>
                        <strong>Redirect loop or 404 on every page:</strong> check that
                        <code class="bg-[#1C232B] px-1 rounded">htdocs/.htaccess</code> matches step 4 and that
                        <code class="bg-[#1C232B] px-1 rounded">public/.htaccess</code> exists.
                    </li>
                    <li>
                        <strong>Database connection failed:</strong> make sure <code
                            class="bg-[#1C232B] px-1 rounded">DB_HOST</code>
                        is the <code class="bg-[#1C232B] px-1 rounded">sqlXXX.infinityfree.com</code> hostname, not
                        <code class="bg-[#1C232B] px-1 rounded">localhost</code>, and that the database name and
                        username include the prefix.
                    </li>
                    <li>
                        <strong>Changes to .env are ignored:</strong> delete the cached config file in
                        <code class="bg-[#1C232B] px-1 rounded">bootstrap/cache</code> (for example <code
                            class="bg-[#1C232B] px-1 rounded">config.php</code>).
                    </li>
                    <li>
                        <strong>Free hosting limits:</strong> no SSH or Artisan, no queue workers (use
                        <code class="bg-[#1C232B] px-1 rounded">QUEUE_CONNECTION=sync</code>), no remote MySQL access,
                        and daily usage limits.
                    </li>
                </ul>
            </section>

        </main>

        <footer class="mt-12 text-center text-gray-600">
            <p>ReiiV. All rights reserved.</p>
        </footer>
    </div>
</body>

</html>
