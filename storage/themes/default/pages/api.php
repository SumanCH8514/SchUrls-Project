<?php $isDarkApi = request()->cookie('darkmode') || \Helpers\App::themeConfig('homestyle', 'darkmode', true); ?>
<style>
@media (min-width: 768px) {
    html, body {
        height: 100%;
        overflow: hidden;
    }
    .api-docs-shell {
        height: calc(100vh - var(--api-nav-h, 76px));
        overflow: hidden;
    }
    .api-docs-shell > .row {
        height: 100%;
        flex-wrap: nowrap;
    }
    .api-docs-sidebar {
        height: 100%;
        overflow-y: auto;
        overscroll-behavior: contain;
        border-right: 1px solid <?php echo $isDarkApi ? 'rgba(148, 163, 184, 0.14)' : '#e2e8f0' ?>;
        background: <?php echo $isDarkApi ? '#0f172a' : '#f8fafc' ?>;
        padding-bottom: 2rem;
    }
    .api-docs-content {
        height: 100%;
        overflow-y: auto;
        overscroll-behavior: contain;
        scroll-behavior: smooth;
        padding-left: 1.75rem;
        padding-right: 1.75rem;
        padding-bottom: 0 !important;
    }
    .api-docs-content > .suman-footer,
    .api-docs-content > footer {
        margin-left: -1.75rem;
        margin-right: -1.75rem;
        margin-top: 3rem;
    }
    .api-docs-sidebar::-webkit-scrollbar,
    .api-docs-content::-webkit-scrollbar {
        width: 6px;
    }
    .api-docs-sidebar::-webkit-scrollbar-thumb,
    .api-docs-content::-webkit-scrollbar-thumb {
        background: <?php echo $isDarkApi ? 'rgba(148, 163, 184, 0.28)' : 'rgba(100, 116, 139, 0.28)' ?>;
        border-radius: 999px;
    }
    .api-docs-sidebar::-webkit-scrollbar-track,
    .api-docs-content::-webkit-scrollbar-track {
        background: transparent;
    }
}
.api-docs-sidebar .list-group-item {
    background: transparent;
    border-color: <?php echo $isDarkApi ? 'rgba(148, 163, 184, 0.08)' : 'rgba(226, 232, 240, 0.7)' ?>;
    font-size: 0.9rem;
    font-weight: 500;
    padding: 0.72rem 1.15rem;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.api-docs-sidebar .list-group-item:hover {
    background: <?php echo $isDarkApi ? 'rgba(37, 99, 235, 0.12)' : 'rgba(37, 99, 235, 0.06)' ?>;
    color: #2563eb;
}
.api-docs-sidebar .list-group-item.api-nav-active {
    background: <?php echo $isDarkApi ? 'rgba(37, 99, 235, 0.18)' : 'rgba(37, 99, 235, 0.1)' ?>;
    color: #2563eb;
    font-weight: 600;
    border-left: 3px solid #2563eb;
}
.api-docs-sidebar h6 {
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.01em;
    padding-top: 0.95rem !important;
    padding-bottom: 0.35rem;
}
.api-group-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 0.72rem 1.15rem;
    font-size: 0.88rem;
    font-weight: 600;
    color: <?php echo $isDarkApi ? '#e2e8f0' : '#0f172a' ?>;
    background: transparent;
    border: 0;
    border-bottom: 1px solid <?php echo $isDarkApi ? 'rgba(148, 163, 184, 0.08)' : 'rgba(226, 232, 240, 0.7)' ?>;
    text-decoration: none !important;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.api-group-toggle:hover {
    background: <?php echo $isDarkApi ? 'rgba(37, 99, 235, 0.1)' : 'rgba(37, 99, 235, 0.05)' ?>;
    color: #2563eb;
}
.api-group-chevron {
    display: inline-flex;
    align-items: center;
    transition: transform 0.2s ease;
    color: <?php echo $isDarkApi ? '#94a3b8' : '#64748b' ?>;
}
.api-group-toggle[aria-expanded="true"] .api-group-chevron {
    transform: rotate(90deg);
    color: #2563eb;
}
.api-subitem {
    padding-left: 1.85rem !important;
    font-size: 0.84rem !important;
    color: <?php echo $isDarkApi ? '#94a3b8' : '#475569' ?>;
}
</style>
<section id="top">
    <div class="container-fluid api-docs-shell">
        <div class="row row-grid">
            <div class="col-md-3 col-lg-2 px-0 api-docs-sidebar" id="api-docs-sidebar">
                <div class="list-group list-group-flush">
                    <a href="#started" data-scroll-to data-scroll-to-offset="50" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">
                        <span><?php ee('Getting Started') ?></span>
                    </a>
                    <a href="#auth" data-scroll-to data-scroll-to-offset="50" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">
                        <span><?php ee('Authentication') ?></span>
                    </a>
                    <?php if(user() && user()->admin): ?>
                    <a href="#oauth" data-trigger="scrollto" data-scroll-to data-scroll-to-offset="50" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">
                        <span><?php ee('OAuth Authentication') ?></span>
                        <span class="badge bg-success small text-white">Admin</span>
                    </a>
                    <?php endif ?>
                    <a href="#rate" data-scroll-to data-scroll-to-offset="50" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">
                        <span><?php ee('Rate Limit') ?></span>
                    </a>
                    <a href="#response" data-scroll-to data-scroll-to-offset="50" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">
                        <span><?php ee('Response Handling') ?></span>
                    </a>
                    <?php foreach($menu as $id => $el): ?>
                        <a href="#<?php echo $id ?>" data-target="#holder-<?php echo $id ?>" data-toggle="collapse" aria-expanded="false" aria-controls="holder-<?php echo $id ?>" class="api-group-toggle">
                            <span class="d-inline-flex align-items-center" style="gap: 0.45rem;">
                                <span><?php echo $el['title'] ?></span>
                                <?php echo ($el['admin']) ? '<small class="badge badge-warning text-xs">'.e('Admin').'</small>' : '' ?>
                            </span>
                            <span class="api-group-chevron"><i data-feather="chevron-right" style="width: 15px; height: 15px;"></i></span>
                        </a>
                        <div class="collapse" id="holder-<?php echo $id ?>">
                            <?php foreach($el['endpoints'] as $anchor => $title): ?>
                                <a href="#<?php echo $anchor ?>" data-scroll-to data-scroll-to-offset="50" class="list-group-item list-group-item-action api-subitem">
                                    <span><?php echo $title ?></span>
                                </a>
                            <?php endforeach ?>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-lg-auto py-5 border-left api-docs-content" id="api-docs-content">
                <div class="mb-5" id="getting-started">
                    <div class="row mb-5">
                        <div class="col-lg-7">
                            <h4 class="mb-5 px-4"><?php ee('API Reference for Developers') ?> <span class="badge badge-success text-sm align-middle">v3</span></h4>
                            <div class="card-header py-4">
                                <h6 class="mb-0" id="started"><i data-feather="terminal" class="mr-3"></i><?php ee('Getting Started') ?></h6>
                            </div>
                            <div class="card-body">
                                <p><?php ee("An API key is required for requests to be processed by the system. Once a user registers, an API key is automatically generated for this user. The API key must be sent with each request (see full example below). If the API key is not sent or is expired, there will be an error. Please make sure to keep your API key secret to prevent abuse.") ?></p>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <?php if(\Core\Auth::logged() && \Core\Auth::user()->has('api') && \Core\Auth::user()->teamPermission('api.create')): ?>
                                <?php $maskedToken = str_repeat('•', max(16, min(32, strlen((string) $token)))); ?>
                                <div class="mt-8">
                                    <p class="mb-2"><strong><?php ee("Your API key") ?></strong></p>
                                    <div class="d-flex align-items-center justify-content-between bg-secondary rounded px-3 py-2 mb-3" style="gap: 0.5rem;">
                                        <code id="api-key-display" data-token="<?php echo htmlspecialchars((string) $token, ENT_QUOTES, 'UTF-8') ?>" data-masked="<?php echo $maskedToken ?>" class="mb-0 text-break" style="font-size: 0.875rem; letter-spacing: 0.04em; color: inherit;"><?php echo $maskedToken ?></code>
                                        <div class="d-inline-flex align-items-center flex-shrink-0" style="gap: 0.35rem;">
                                            <button type="button" id="toggle-api-key-btn" class="btn btn-sm btn-white border px-2 py-1" title="<?php ee('Show API Key') ?>" aria-label="<?php ee('Show API Key') ?>">
                                                <i data-feather="eye" style="width: 15px; height: 15px;"></i>
                                            </button>
                                            <button type="button" id="copy-api-key-btn" class="btn btn-sm btn-white border px-2 py-1" title="<?php ee('Copy') ?>" aria-label="<?php ee('Copy') ?>">
                                                <i data-feather="copy" style="width: 15px; height: 15px;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <a href="<?php echo route('settings') ?>" class="btn btn-primary btn-sm delete" title="<?php ee("Regenerate API Key") ?>" data-content="<?php ee("If you proceed, your current applications will not work anymore. You will need to change your api key for it to work again.") ?>"><?php ee("Regenerate") ?></a>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
                <div class="mb-5" id="auth">
                    <div class="row mb-5">
                        <div class="col-lg-7">
                            <div class="card-header py-4">
                                <h6 class="mb-0" id="auth"><i data-feather="terminal" class="mr-3"></i><?php ee('Authentication') ?></h6>
                            </div>
                            <div class="card-body">
                                <p><?php ee("To authenticate with the API system, you need to send your API key as an authorization token with each request. You can see sample code below.") ?></p>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="mt-8 p-3 bg-secondary rounded">
                                <div class="btn-group code-lang mb-3">
                                    <a href="#curl" class="btn btn-dark btn-xs active">cURL</a>
                                    <a href="#php" class="btn btn-dark btn-xs">PHP</a>
                                    <a href="#nodejs" class="btn btn-dark btn-xs">Node.js</a>
                                    <a href="#python" class="btn btn-dark btn-xs">Python</a>
                                    <a href="#cpound" class="btn btn-dark btn-xs">C#</a>
                                </div>
                                <div class="code-selector" data-id="curl">
                                    <pre><code class="rounded bash"><?php echo str_replace("                  ","", "curl --location --request POST '".route('api.account.get')."' \
                                    --header 'Authorization: Bearer {$token}' \
                                    --header 'Content-Type: application/json' \ ") ?></code></pre>
                                </div>
                                <div class="code-selector" data-id="php">
                                    <pre><code class="rounded php"><?php echo str_replace("                  ","", '$curl = curl_init();
                                    curl_setopt_array($curl, array(
                                        CURLOPT_URL => "'.route('api.account.get').'",
                                        CURLOPT_RETURNTRANSFER => true,
                                        CURLOPT_MAXREDIRS => 2,
                                        CURLOPT_TIMEOUT => 10,
                                        CURLOPT_FOLLOWLOCATION => true,
                                        CURLOPT_CUSTOMREQUEST => "POST",
                                        CURLOPT_HTTPHEADER => [
                                            "Authorization: Bearer '.$token.'",
                                            "Content-Type: application/json",
                                        ],
                                    ));

                                    $response = curl_exec($curl);') ?></code></pre>
                                </div>
                                <div class="code-selector" data-id="nodejs">
                                    <pre><code class="rounded js"><?php echo str_replace("                  ","", 'var request = require(\'request\');
                                    var options = {
                                        \'method\': \'POST\',
                                        \'url\': \''.route('api.account.get').'\',
                                        \'headers\': {
                                            \'Authorization\': \'Bearer '.$token.'\',
                                            \'Content-Type\': \'application/json\'
                                        },
                                        body: \'\'
                                    };
                                    request(options, function (error, response) {
                                        if (error) throw new Error(error);
                                        console.log(response.body);
                                    });') ?></code></pre>
                                </div>
                                <div class="code-selector" data-id="python">
                                    <pre><code class="rounded js"><?php echo str_replace("                  ","", 'import requests
                                    url = "'.route('api.account.get').'"
                                    payload = {}
                                    headers = {
                                      \'Authorization\': \'Bearer '.$token.'\',
                                      \'Content-Type\': \'application/json\'
                                    }
                                    response = requests.request("GET", url, headers=headers, json=payload)
                                    print(response.text)
                                    ') ?></code></pre>
                                </div>
                                <div class="code-selector" data-id="cpound">
                                    <pre><code class="rounded js"><?php echo str_replace("                  ","", 'var client = new HttpClient();
                                    var request = new HttpRequestMessage(HttpMethod.Get, "'.route('api.account.get').'");
                                    request.Headers.Add("Authorization", "Bearer '.$token.'");
                                    var content = new StringContent("{}", System.Text.Encoding.UTF8, "application/json");
                                    request.Content = content;
                                    var response = await client.SendAsync(request);
                                    response.EnsureSuccessStatusCode();
                                    Console.WriteLine(await response.Content.ReadAsStringAsync());                                        
                                    ') ?></code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if(user() && user()->admin): ?>
                <div class="mb-5" id="oauth">
                    <div class="row mb-5">
                        <div class="col-lg-7 text-start">
                            <div class="card-header py-4">
                                <h6 class="mb-0 fw-bolder" id="auth"><i data-feather="terminal" class="mr-3"></i> <?php ee('OAuth Authentication') ?></h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-5">
                                    <p><?php ee('OAuth allows you to integrate our services into your application while letting users securely authenticate without sharing their passwords. The flow consists of three main steps:') ?></p>
                                    <ol>
                                        <li><?php ee('Redirect users to our authorization page') ?></li>
                                        <li><?php ee('Users approve your application access') ?></li>
                                        <li><?php ee('Exchange the authorization code for an access token') ?></li>
                                    </ol>
                                </div>

                                <div class="mb-5">
                                    <h6 class="fw-bold mb-3"><?php ee('Step 1: Create OAuth Application') ?></h6>
                                    <p><?php ee('Before you begin, you need to create an OAuth application in your admin dashboard. You will receive:') ?></p>
                                    <ul>
                                        <li><?php ee('Client ID') ?></li>
                                        <li><?php ee('Client Secret') ?></li>
                                    </ul>
                                    <div class="alert alert-warning">
                                        <?php ee('Keep your Client Secret secure and never share it publicly!') ?>
                                    </div>
                                </div>

                                <div class="mb-5">
                                    <h6 class="fw-bold mb-3"><?php ee('Step 2: Authorization Request') ?></h6>
                                    <p><?php ee('To begin the OAuth flow, redirect users to our authorization URL:') ?></p>
                                    
                                    <pre class="bg-dark text-white p-3 rounded">GET <?php echo route('oauth.authorize') ?>?clientid=YOUR_CLIENT_ID&redirect=YOUR_REDIRECT_URI</pre>
                                    
                                    <p class="mt-3"><?php ee('Parameters:') ?></p>
                                    <ul>
                                        <li><code>clientid</code>: <?php ee('Your OAuth client ID') ?></li>
                                        <li><code>redirect</code>: <?php ee('Must match the redirect URI you registered') ?></li>
                                    </ul>
                                </div>

                                <div class="mb-5">
                                    <h6 class="fw-bold mb-3"><?php ee('Step 3: Handle the Callback') ?></h6>
                                    <p><?php ee('After user authorization, we will redirect to your redirect_uri with an authorization code:') ?></p>
                                    
                                    <pre class="bg-dark text-white p-3 rounded">YOUR_REDIRECT_URI?code=AUTHORIZATION_CODE</pre>
                                </div>

                                <div class="mb-5">
                                    <h6 class="fw-bold mb-3"><?php ee('Step 4: Exchange Code for Token') ?></h6>
                                    <p><?php ee('Exchange the authorization code for an access token by making a POST request') ?></p>
                                    
                                    <pre class="bg-dark text-white p-3 rounded">POST <?php echo route('api.oauth.token') ?></br>Content-Type: application/json</br>{</br> "code": "AUTHORIZATION_CODE",</br> "secret": "YOUR_CLIENT_SECRET"</br>}</pre>

                                    <p class="mt-3"><?php ee('Successful response') ?></p>
                                    <pre class="bg-dark text-white p-3 rounded">{<br>"error": false,<br>"access_token": "YOUR_ACCESS_TOKEN",<br>"expires_at": 1234567890<br>}</pre>
                                </div>

                                <div class="mb-5">
                                    <h6 class="mb-3 fw-bold"><?php ee('Using the Access Token') ?></h6>
                                    <p><?php ee('Include the access token in the Authorization header for API requests:') ?></p>
                                    
                                    <pre class="bg-dark text-white p-3 rounded">GET <?php echo route('api.account.get') ?><br>Authorization: Bearer YOUR_ACCESS_TOKEN</pre>

                                    <div class="alert alert-info mt-3">
                                        <?php ee('Access tokens expire after 1 year and will need to be refreshed by repeating the OAuth flow.') ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <?php endif ?>
                <div id="ratelimit" class="row mb-5">
                    <div class="col-lg-7">
                        <div class="card-header py-4">
                            <h6 class="mb-0" id="rate"><i data-feather="terminal" class="mr-3"></i><?php ee('Rate Limit') ?></h6>
                        </div>
                        <div class="card-body">
                            <p><?php ee("Our API has a rate limiter to safeguard against spike in requests to maximize its stability. Our rate limiter is currently caped at {x} requests per {y} minute.", null, ['x' => $rate[0], 'y' => $rate[1]]) ?></p>

                            <p><?php ee('Several headers will be sent alongside the response and these can be examined to determine various information about the request.') ?></p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="mt-7">
                            <pre class="code bg-secondary rounded p-3">X-RateLimit-Limit: <?php echo $rate[0] ?><br>X-RateLimit-Remaining: <?php echo $rate[0]-1 ?><br>X-RateLimit-Reset: TIMESTAMP</pre>
                        </div>
                    </div>
                </div>
                <div id="responsehandling" class="row mb-5">
                    <div class="col-lg-7">
                        <div class="card-header py-4">
                            <h6 class="mb-0" id="response"><i data-feather="terminal" class="mr-3"></i><?php ee('Response Handling') ?></h6>
                        </div>
                        <div class="card-body">
                            <p><?php ee('All API response are returned in JSON format by default. To convert this into usable data, the appropriate function will need to be used according to the language. In PHP, the function json_decode() can be used to convert the data to either an object (default) or an array (set the second parameter to true). It is very important to check the error key as that provides information on whether there was an error or not. You can also check the header code.') ?></p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="mt-7">
                            <pre class="code bg-secondary rounded p-3"><code class="rounded json"><?php echo str_replace("                  ","", '{
                                        "error": 1,
                                        "message": "An error ocurred"
                                    }') ?></code></pre>
                        </div>
                    </div>
                </div>
                <?php foreach($content as $id => $el): ?>
                    <hr id="<?php echo $id ?>">
                    <h4 class="mb-5 px-4"><a href="#<?php echo $id ?>"><i data-feather="bookmark" class="mr-3"></i></a>  <?php echo $el['title'] ?></h4>
                    <?php if($el['description']):?><p class="mt-2 ml-4"><?php echo $el['description'] ?></p><?php endif ?>
                    <?php foreach($el['endpoints'] as $key => $data): ?>
                        <div id="<?php echo $id.'-'.$key ?>" class="row mb-5">
                            <div class="col-lg-7">
                                <div class="card-header">
                                    <h6 class="mb-0" id="<?php echo \Core\Helper::slug($data['title']) ?>"><i data-feather="terminal" class="mr-3"></i><?php echo $data['title'] ?></h6>
                                </div>
                                <div class="card-body">
                                    <span class="badge badge-<?php echo \Helpers\App::apiMethodColor($data['method']) ?> mr-2 align-middle text-xs"><?php echo $data['method'] ?></span> <code><?php echo $data['route'] ?></code>
                                    <p class="mt-3"><?php echo $data['description'] ?></p>
                                    <?php if($data['parameters']): ?>
                                        <div class="table-responsive mt-4">
                                            <table class="table">
                                                <thead><tr><th><strong><?php ee("Parameter") ?></strong></th><th><strong><?php ee("Description") ?></strong></th></tr></thead>
                                                <tbody>
                                                <?php foreach($data['parameters'] as $param => $desc): ?>
                                                <tr>
                                                    <td><?php echo $param ?></td>
                                                    <td><?php echo $desc ?></td>
                                                </tr>
                                                <?php endforeach ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="mt-3 p-3 bg-secondary rounded">
                                    <div class="btn-group code-lang mb-3">
                                        <a href="#curl" class="btn btn-dark btn-xs active">cURL</a>
                                        <a href="#php" class="btn btn-dark btn-xs">PHP</a>
                                        <a href="#nodejs" class="btn btn-dark btn-xs">Node.js</a>
                                        <a href="#python" class="btn btn-dark btn-xs">Python</a>
                                        <a href="#cpound" class="btn btn-dark btn-xs">C#</a>
                                    </div>
                                    <div class="code-selector" data-id="curl">
                                        <pre><code class="rounded bash"><?php echo str_replace("                                        ","", "curl --location --request ".$data['method']." '".$data['route']."' \
                                        --header 'Authorization: Bearer {$token}' \
                                        --header 'Content-Type: application/json' \
                                        ".(
                                            $data['code'] ? '--data-raw \''.json_encode($data['code'], JSON_PRETTY_PRINT) .'\'' : ''
                                        )."") ?></code></pre>
                                    </div>
                                    <div class="code-selector" data-id="php">
                                        <pre><code class="rounded php"><?php echo str_replace("                                            ","", '$curl = curl_init();

                                            curl_setopt_array($curl, array(
                                                CURLOPT_URL => "'.$data['route'].'",
                                                CURLOPT_RETURNTRANSFER => true,
                                                CURLOPT_MAXREDIRS => 2,
                                                CURLOPT_TIMEOUT => 10,
                                                CURLOPT_FOLLOWLOCATION => true,
                                                CURLOPT_CUSTOMREQUEST => "'.$data['method'].'",
                                                CURLOPT_HTTPHEADER => [
                                                    "Authorization: Bearer '.$token.'",
                                                    "Content-Type: application/json",
                                                ],
                                                '.(
                                                    $data['code'] ? 'CURLOPT_POSTFIELDS => 
                                                    \''.str_replace("\n","\n\t", json_encode($data['code'], JSON_PRETTY_PRINT)).'\',' : ''
                                                ).'
                                            ));

                                            $response = curl_exec($curl);

                                            curl_close($curl);
                                            echo $response;') ?></code></pre>
                                    </div>
                                    <div class="code-selector" data-id="nodejs">
                                        <pre><code class="rounded js"><?php echo str_replace("                                        ","", 'var request = require(\'request\');
                                        var options = {
                                            \'method\': \''.$data['method'].'\',
                                            \'url\': \''.$data['route'].'\',
                                            \'headers\': {
                                                \'Authorization\': \'Bearer '.$token.'\',
                                                \'Content-Type\': \'application/json\'
                                            },
                                            '.(
                                                $data['code'] ? 'body: JSON.stringify('.json_encode($data['code'], JSON_PRETTY_PRINT) .'),' : ''
                                            ).'
                                        };
                                        request(options, function (error, response) {
                                            if (error) throw new Error(error);
                                            console.log(response.body);
                                        });') ?></code></pre>
                                    </div>
                                    <div class="code-selector" data-id="python">
                                        <pre><code class="rounded js"><?php echo str_replace("                                        ","", 'import requests
                                        url = "'.$data['route'].'"
                                        payload = '.($data['code'] ? json_encode($data['code'], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) : '{}').'
                                        headers = {
                                            \'Authorization\': \'Bearer '.$token.'\',
                                            \'Content-Type\': \'application/json\'
                                        }
                                        response = requests.request("'.$data['method'].'", url, headers=headers, json=payload)
                                        print(response.text)
                                        ') ?></code></pre>
                                    </div>
                                    <div class="code-selector" data-id="cpound">
                                        <pre><code class="rounded js"><?php echo str_replace("                                        ","", 'var client = new HttpClient();
                                        var request = new HttpRequestMessage(HttpMethod.'.ucfirst(strtolower($data['method'])).', "'.$data['route'].'");
                                        request.Headers.Add("Authorization", "Bearer '.$token.'");
                                        var content = new StringContent("'.($data['code'] ? json_encode($data['code'], JSON_PRETTY_PRINT) : '{}').'", System.Text.Encoding.UTF8, "application/json");
                                        request.Content = content;
                                        var response = await client.SendAsync(request);
                                        response.EnsureSuccessStatusCode();
                                        Console.WriteLine(await response.Content.ReadAsStringAsync());                                        
                                        ') ?></code></pre>
                                    </div>
                                </div>
                                <h6 class="my-3"><?php ee("Server response") ?></h6>
                                <div class="p-3 bg-secondary rounded">
                                    <pre><code class="rounded json"><?php echo json_encode($data['response'], JSON_PRETTY_PRINT) ?></code></pre>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var header = document.getElementById('header-main');
    var sidebar = document.getElementById('api-docs-sidebar');
    var content = document.getElementById('api-docs-content');
    if (!sidebar || !content) return;

    function updateNavHeight() {
        var h = header ? header.getBoundingClientRect().height : 76;
        document.documentElement.style.setProperty('--api-nav-h', Math.ceil(h) + 'px');
    }
    updateNavHeight();
    window.addEventListener('resize', updateNavHeight);

    var footerEl = document.querySelector('body > .suman-footer, body > footer');
    var footerOriginalNext = footerEl ? footerEl.nextSibling : null;
    function placeFooter() {
        if (!footerEl) return;
        if (window.innerWidth >= 768) {
            if (footerEl.parentElement !== content) {
                content.appendChild(footerEl);
            }
        } else if (footerEl.parentElement === content) {
            document.body.insertBefore(footerEl, footerOriginalNext);
        }
    }
    placeFooter();
    window.addEventListener('resize', placeFooter);

    var navLinks = sidebar.querySelectorAll('a[data-scroll-to]');
    navLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (window.innerWidth < 768) return;
            var href = link.getAttribute('href');
            if (!href || href.charAt(0) !== '#') return;
            var target = content.querySelector(href);
            if (!target) return;

            e.preventDefault();
            e.stopPropagation();

            navLinks.forEach(function (item) { item.classList.remove('api-nav-active'); });
            link.classList.add('api-nav-active');

            var contentRect = content.getBoundingClientRect();
            var targetRect = target.getBoundingClientRect();
            var top = content.scrollTop + (targetRect.top - contentRect.top) - 24;
            content.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
            history.replaceState(null, '', href);
        }, true);
    });

    var topBtn = document.querySelector('a[href="#top"][data-scroll-to]');
    if (topBtn) {
        topBtn.addEventListener('click', function (e) {
            if (window.innerWidth < 768) return;
            e.preventDefault();
            e.stopPropagation();
            content.scrollTo({ top: 0, behavior: 'smooth' });
        }, true);
    }

    var apiKeyDisplay = document.getElementById('api-key-display');
    var toggleApiKeyBtn = document.getElementById('toggle-api-key-btn');
    var copyApiKeyBtn = document.getElementById('copy-api-key-btn');
    if (apiKeyDisplay && toggleApiKeyBtn) {
        var isVisible = false;
        var eyeSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        var eyeOffSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';
        toggleApiKeyBtn.addEventListener('click', function () {
            isVisible = !isVisible;
            apiKeyDisplay.textContent = isVisible
                ? apiKeyDisplay.getAttribute('data-token')
                : apiKeyDisplay.getAttribute('data-masked');
            toggleApiKeyBtn.innerHTML = isVisible ? eyeOffSvg : eyeSvg;
            toggleApiKeyBtn.title = isVisible ? '<?php echo e('Hide API Key') ?>' : '<?php echo e('Show API Key') ?>';
        });
    }
    if (apiKeyDisplay && copyApiKeyBtn) {
        var copySvg = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>';
        var checkSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
        copyApiKeyBtn.addEventListener('click', function () {
            var token = apiKeyDisplay.getAttribute('data-token') || '';
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(token).then(function () {
                    copyApiKeyBtn.innerHTML = checkSvg;
                    setTimeout(function () { copyApiKeyBtn.innerHTML = copySvg; }, 1500);
                });
            }
        });
    }
});
</script>