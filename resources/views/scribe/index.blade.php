<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Laravel API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://127.0.0.1:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.9.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.9.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-employes">
                                <a href="#endpoints-GETapi-employes">GET /api/employes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-employes">
                                <a href="#endpoints-POSTapi-employes">POST /api/employes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-employes--id-">
                                <a href="#endpoints-GETapi-employes--id-">GET /api/employes/{employe}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-employes--id-">
                                <a href="#endpoints-PUTapi-employes--id-">PUT/PATCH /api/employes/{employe}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-employes--id-">
                                <a href="#endpoints-DELETEapi-employes--id-">DELETE /api/employes/{employe}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-vehicules">
                                <a href="#endpoints-GETapi-vehicules">GET /api/vehicules</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-vehicules">
                                <a href="#endpoints-POSTapi-vehicules">POST /api/vehicules</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-vehicules--id-">
                                <a href="#endpoints-GETapi-vehicules--id-">GET /api/vehicules/{vehicule}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-vehicules--id-">
                                <a href="#endpoints-PUTapi-vehicules--id-">PUT/PATCH /api/vehicules/{vehicule}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-vehicules--id-">
                                <a href="#endpoints-DELETEapi-vehicules--id-">DELETE /api/vehicules/{vehicule}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-vehicules--vehicule_id--employe">
                                <a href="#endpoints-GETapi-vehicules--vehicule_id--employe">GET /api/vehicules/{vehicule}/employe
Récupérer le propriétaire d'un véhicule</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-vehicules--vehicule_id--trajets">
                                <a href="#endpoints-GETapi-vehicules--vehicule_id--trajets">GET /api/vehicules/{vehicule}/trajets
Récupère tous les trajets pour un véhicule donné</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-vehicules-modele--modele-">
                                <a href="#endpoints-GETapi-vehicules-modele--modele-">GET /api/vehicules/modele/{modele}
Lister tous les véhicules pour un modèle donné</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: March 24, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://127.0.0.1:8000</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-GETapi-employes">GET /api/employes</h2>

<p>
</p>



<span id="example-requests-GETapi-employes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/employes" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/employes"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-employes">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 1,
        &quot;nom&quot;: &quot;Dupont&quot;,
        &quot;prenom&quot;: &quot;Marie&quot;,
        &quot;email&quot;: &quot;marie.dupont@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 2,
        &quot;nom&quot;: &quot;Martin&quot;,
        &quot;prenom&quot;: &quot;Lucas&quot;,
        &quot;email&quot;: &quot;lucas.martin@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 3,
        &quot;nom&quot;: &quot;Bernard&quot;,
        &quot;prenom&quot;: &quot;Emma&quot;,
        &quot;email&quot;: &quot;emma.bernard@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 4,
        &quot;nom&quot;: &quot;Petit&quot;,
        &quot;prenom&quot;: &quot;Hugo&quot;,
        &quot;email&quot;: &quot;hugo.petit@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 5,
        &quot;nom&quot;: &quot;Robert&quot;,
        &quot;prenom&quot;: &quot;Chloe&quot;,
        &quot;email&quot;: &quot;chloe.robert@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 6,
        &quot;nom&quot;: &quot;Richard&quot;,
        &quot;prenom&quot;: &quot;Nathan&quot;,
        &quot;email&quot;: &quot;nathan.richard@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 7,
        &quot;nom&quot;: &quot;Durand&quot;,
        &quot;prenom&quot;: &quot;Lea&quot;,
        &quot;email&quot;: &quot;lea.durand@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 8,
        &quot;nom&quot;: &quot;Moreau&quot;,
        &quot;prenom&quot;: &quot;Tom&quot;,
        &quot;email&quot;: &quot;tom.moreau@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 9,
        &quot;nom&quot;: &quot;Simon&quot;,
        &quot;prenom&quot;: &quot;Jade&quot;,
        &quot;email&quot;: &quot;jade.simon@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 10,
        &quot;nom&quot;: &quot;Laurent&quot;,
        &quot;prenom&quot;: &quot;Enzo&quot;,
        &quot;email&quot;: &quot;enzo.laurent@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
    },
    {
        &quot;id&quot;: 11,
        &quot;nom&quot;: &quot;Test&quot;,
        &quot;prenom&quot;: &quot;SansVoiture&quot;,
        &quot;email&quot;: &quot;test.sansvoiture.20260321164203@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-21T16:42:03.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-21T16:42:03.000000Z&quot;
    },
    {
        &quot;id&quot;: 12,
        &quot;nom&quot;: &quot;Schamberger&quot;,
        &quot;prenom&quot;: &quot;Delpha&quot;,
        &quot;email&quot;: &quot;lavon.leffler@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:32.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:32.000000Z&quot;
    },
    {
        &quot;id&quot;: 13,
        &quot;nom&quot;: &quot;Satterfield&quot;,
        &quot;prenom&quot;: &quot;Bradly&quot;,
        &quot;email&quot;: &quot;kozey.elinor@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 14,
        &quot;nom&quot;: &quot;Renner&quot;,
        &quot;prenom&quot;: &quot;Loyal&quot;,
        &quot;email&quot;: &quot;rath.heath@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 15,
        &quot;nom&quot;: &quot;Schinner&quot;,
        &quot;prenom&quot;: &quot;Darien&quot;,
        &quot;email&quot;: &quot;lgaylord@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 16,
        &quot;nom&quot;: &quot;Wehner&quot;,
        &quot;prenom&quot;: &quot;Nyasia&quot;,
        &quot;email&quot;: &quot;candelario.huels@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 17,
        &quot;nom&quot;: &quot;Langosh&quot;,
        &quot;prenom&quot;: &quot;Demetrius&quot;,
        &quot;email&quot;: &quot;dashawn68@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 18,
        &quot;nom&quot;: &quot;Dietrich&quot;,
        &quot;prenom&quot;: &quot;Cleora&quot;,
        &quot;email&quot;: &quot;xconsidine@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 19,
        &quot;nom&quot;: &quot;Wuckert&quot;,
        &quot;prenom&quot;: &quot;Kyler&quot;,
        &quot;email&quot;: &quot;pbergnaum@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 20,
        &quot;nom&quot;: &quot;Waters&quot;,
        &quot;prenom&quot;: &quot;Courtney&quot;,
        &quot;email&quot;: &quot;margaretta.schimmel@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:33.000000Z&quot;
    },
    {
        &quot;id&quot;: 21,
        &quot;nom&quot;: &quot;Cummings&quot;,
        &quot;prenom&quot;: &quot;Christop&quot;,
        &quot;email&quot;: &quot;lesly86@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T21:25:34.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T21:25:34.000000Z&quot;
    },
    {
        &quot;id&quot;: 22,
        &quot;nom&quot;: &quot;Test&quot;,
        &quot;prenom&quot;: &quot;CampusOKVoiture&quot;,
        &quot;email&quot;: &quot;middleware.test.1@iut.fr&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;
    },
    {
        &quot;id&quot;: 23,
        &quot;nom&quot;: &quot;Test&quot;,
        &quot;prenom&quot;: &quot;CampusOKSansVoiture&quot;,
        &quot;email&quot;: &quot;middleware.test.2@iut.fr&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;
    },
    {
        &quot;id&quot;: 24,
        &quot;nom&quot;: &quot;Test&quot;,
        &quot;prenom&quot;: &quot;SansCampus&quot;,
        &quot;email&quot;: &quot;middleware.test.3@iut.fr&quot;,
        &quot;created_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-employes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-employes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-employes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-employes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-employes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-employes" data-method="GET"
      data-path="api/employes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-employes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-employes"
                    onclick="tryItOut('GETapi-employes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-employes"
                    onclick="cancelTryOut('GETapi-employes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-employes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/employes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-employes">POST /api/employes</h2>

<p>
</p>



<span id="example-requests-POSTapi-employes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/employes" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nom\": \"b\",
    \"prenom\": \"n\",
    \"email\": \"ashly64@example.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/employes"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nom": "b",
    "prenom": "n",
    "email": "ashly64@example.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employes">
</span>
<span id="execution-results-POSTapi-employes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employes" data-method="POST"
      data-path="api/employes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employes"
                    onclick="tryItOut('POSTapi-employes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employes"
                    onclick="cancelTryOut('POSTapi-employes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nom</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nom"                data-endpoint="POSTapi-employes"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>prenom</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="prenom"                data-endpoint="POSTapi-employes"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-employes"
               value="ashly64@example.com"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 255 characters. Example: <code>ashly64@example.com</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-employes--id-">GET /api/employes/{employe}</h2>

<p>
</p>



<span id="example-requests-GETapi-employes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/employes/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/employes/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-employes--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 1,
    &quot;nom&quot;: &quot;Dupont&quot;,
    &quot;prenom&quot;: &quot;Marie&quot;,
    &quot;email&quot;: &quot;marie.dupont@example.com&quot;,
    &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-employes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-employes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-employes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-employes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-employes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-employes--id-" data-method="GET"
      data-path="api/employes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-employes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-employes--id-"
                    onclick="tryItOut('GETapi-employes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-employes--id-"
                    onclick="cancelTryOut('GETapi-employes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-employes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/employes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-employes--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the employe. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-employes--id-">PUT/PATCH /api/employes/{employe}</h2>

<p>
</p>



<span id="example-requests-PUTapi-employes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/employes/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nom\": \"b\",
    \"prenom\": \"n\",
    \"email\": \"ashly64@example.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/employes/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nom": "b",
    "prenom": "n",
    "email": "ashly64@example.com"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-employes--id-">
</span>
<span id="execution-results-PUTapi-employes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-employes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-employes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-employes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-employes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-employes--id-" data-method="PUT"
      data-path="api/employes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-employes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-employes--id-"
                    onclick="tryItOut('PUTapi-employes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-employes--id-"
                    onclick="cancelTryOut('PUTapi-employes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-employes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/employes/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/employes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-employes--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the employe. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nom</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nom"                data-endpoint="PUTapi-employes--id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>prenom</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="prenom"                data-endpoint="PUTapi-employes--id-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="PUTapi-employes--id-"
               value="ashly64@example.com"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 255 characters. Example: <code>ashly64@example.com</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-employes--id-">DELETE /api/employes/{employe}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-employes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/employes/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/employes/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-employes--id-">
</span>
<span id="execution-results-DELETEapi-employes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-employes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-employes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-employes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-employes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-employes--id-" data-method="DELETE"
      data-path="api/employes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-employes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-employes--id-"
                    onclick="tryItOut('DELETEapi-employes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-employes--id-"
                    onclick="cancelTryOut('DELETEapi-employes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-employes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/employes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-employes--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the employe. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-vehicules">GET /api/vehicules</h2>

<p>
</p>



<span id="example-requests-GETapi-vehicules">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/vehicules" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-vehicules">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 1,
        &quot;modele&quot;: &quot;Peugeot 208&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 1,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 2,
        &quot;modele&quot;: &quot;Renault Clio&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 3,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 3,
        &quot;modele&quot;: &quot;Toyota Yaris&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 3,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 4,
        &quot;modele&quot;: &quot;Volkswagen Golf&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 4,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 5,
        &quot;modele&quot;: &quot;Peugeot 3008&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 4,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 6,
        &quot;modele&quot;: &quot;Citroen C3&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 4,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 7,
        &quot;modele&quot;: &quot;Dacia Sandero&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 6,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 8,
        &quot;modele&quot;: &quot;Ford Fiesta&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 7,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 9,
        &quot;modele&quot;: &quot;Hyundai i20&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 7,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 10,
        &quot;modele&quot;: &quot;Kia Rio&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 9,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 11,
        &quot;modele&quot;: &quot;Skoda Fabia&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 10,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 12,
        &quot;modele&quot;: &quot;Seat Ibiza&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 10,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 13,
        &quot;modele&quot;: &quot;Nissan Micra&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 10,
        &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
    },
    {
        &quot;id&quot;: 14,
        &quot;modele&quot;: &quot;Ferrari&quot;,
        &quot;nbr_places&quot;: 2,
        &quot;employe_id&quot;: 11,
        &quot;created_at&quot;: &quot;2026-03-21T16:47:47.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-21T16:47:47.000000Z&quot;
    },
    {
        &quot;id&quot;: 15,
        &quot;modele&quot;: &quot;BusTest&quot;,
        &quot;nbr_places&quot;: 9,
        &quot;employe_id&quot;: 1,
        &quot;created_at&quot;: &quot;2026-03-21T17:39:01.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-21T17:39:01.000000Z&quot;
    },
    {
        &quot;id&quot;: 16,
        &quot;modele&quot;: &quot;BusTest&quot;,
        &quot;nbr_places&quot;: 9,
        &quot;employe_id&quot;: 1,
        &quot;created_at&quot;: &quot;2026-03-21T17:39:18.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-21T17:39:18.000000Z&quot;
    },
    {
        &quot;id&quot;: 17,
        &quot;modele&quot;: &quot;Clio Test&quot;,
        &quot;nbr_places&quot;: 5,
        &quot;employe_id&quot;: 22,
        &quot;created_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-23T22:41:38.000000Z&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-vehicules" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-vehicules"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-vehicules"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-vehicules" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-vehicules">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-vehicules" data-method="GET"
      data-path="api/vehicules"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-vehicules', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-vehicules"
                    onclick="tryItOut('GETapi-vehicules');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-vehicules"
                    onclick="cancelTryOut('GETapi-vehicules');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-vehicules"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/vehicules</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-vehicules"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-vehicules"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-vehicules">POST /api/vehicules</h2>

<p>
</p>



<span id="example-requests-POSTapi-vehicules">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/vehicules" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"modele\": \"b\",
    \"nbr_places\": 22,
    \"employe_id\": 16
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "modele": "b",
    "nbr_places": 22,
    "employe_id": 16
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-vehicules">
</span>
<span id="execution-results-POSTapi-vehicules" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-vehicules"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-vehicules"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-vehicules" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-vehicules">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-vehicules" data-method="POST"
      data-path="api/vehicules"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-vehicules', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-vehicules"
                    onclick="tryItOut('POSTapi-vehicules');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-vehicules"
                    onclick="cancelTryOut('POSTapi-vehicules');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-vehicules"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/vehicules</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-vehicules"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-vehicules"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>modele</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="modele"                data-endpoint="POSTapi-vehicules"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nbr_places</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nbr_places"                data-endpoint="POSTapi-vehicules"
               value="22"
               data-component="body">
    <br>
<p>Must not be greater than 255. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employe_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employe_id"                data-endpoint="POSTapi-vehicules"
               value="16"
               data-component="body">
    <br>
<p>The <code>id</code> of an existing record in the employes table. Example: <code>16</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-vehicules--id-">GET /api/vehicules/{vehicule}</h2>

<p>
</p>



<span id="example-requests-GETapi-vehicules--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/vehicules/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-vehicules--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 1,
    &quot;modele&quot;: &quot;Peugeot 208&quot;,
    &quot;nbr_places&quot;: 5,
    &quot;employe_id&quot;: 1,
    &quot;created_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-03-13T10:46:48.000000Z&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-vehicules--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-vehicules--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-vehicules--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-vehicules--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-vehicules--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-vehicules--id-" data-method="GET"
      data-path="api/vehicules/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-vehicules--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-vehicules--id-"
                    onclick="tryItOut('GETapi-vehicules--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-vehicules--id-"
                    onclick="cancelTryOut('GETapi-vehicules--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-vehicules--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/vehicules/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-vehicules--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-vehicules--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-vehicules--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vehicule. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-vehicules--id-">PUT/PATCH /api/vehicules/{vehicule}</h2>

<p>
</p>



<span id="example-requests-PUTapi-vehicules--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/vehicules/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"modele\": \"b\",
    \"nbr_places\": 22,
    \"employe_id\": 16
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "modele": "b",
    "nbr_places": 22,
    "employe_id": 16
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-vehicules--id-">
</span>
<span id="execution-results-PUTapi-vehicules--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-vehicules--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-vehicules--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-vehicules--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-vehicules--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-vehicules--id-" data-method="PUT"
      data-path="api/vehicules/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-vehicules--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-vehicules--id-"
                    onclick="tryItOut('PUTapi-vehicules--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-vehicules--id-"
                    onclick="cancelTryOut('PUTapi-vehicules--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-vehicules--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/vehicules/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/vehicules/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-vehicules--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-vehicules--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-vehicules--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vehicule. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>modele</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="modele"                data-endpoint="PUTapi-vehicules--id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nbr_places</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nbr_places"                data-endpoint="PUTapi-vehicules--id-"
               value="22"
               data-component="body">
    <br>
<p>Must not be greater than 255. Example: <code>22</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employe_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employe_id"                data-endpoint="PUTapi-vehicules--id-"
               value="16"
               data-component="body">
    <br>
<p>The <code>id</code> of an existing record in the employes table. Example: <code>16</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-vehicules--id-">DELETE /api/vehicules/{vehicule}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-vehicules--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/vehicules/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-vehicules--id-">
</span>
<span id="execution-results-DELETEapi-vehicules--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-vehicules--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-vehicules--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-vehicules--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-vehicules--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-vehicules--id-" data-method="DELETE"
      data-path="api/vehicules/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-vehicules--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-vehicules--id-"
                    onclick="tryItOut('DELETEapi-vehicules--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-vehicules--id-"
                    onclick="cancelTryOut('DELETEapi-vehicules--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-vehicules--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/vehicules/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-vehicules--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-vehicules--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-vehicules--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vehicule. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-vehicules--vehicule_id--employe">GET /api/vehicules/{vehicule}/employe
Récupérer le propriétaire d&#039;un véhicule</h2>

<p>
</p>



<span id="example-requests-GETapi-vehicules--vehicule_id--employe">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/vehicules/1/employe" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules/1/employe"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-vehicules--vehicule_id--employe">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 1,
    &quot;nom&quot;: &quot;Dupont&quot;,
    &quot;prenom&quot;: &quot;Marie&quot;,
    &quot;email&quot;: &quot;marie.dupont@example.com&quot;,
    &quot;created_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-03-12T21:11:46.000000Z&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-vehicules--vehicule_id--employe" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-vehicules--vehicule_id--employe"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-vehicules--vehicule_id--employe"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-vehicules--vehicule_id--employe" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-vehicules--vehicule_id--employe">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-vehicules--vehicule_id--employe" data-method="GET"
      data-path="api/vehicules/{vehicule_id}/employe"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-vehicules--vehicule_id--employe', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-vehicules--vehicule_id--employe"
                    onclick="tryItOut('GETapi-vehicules--vehicule_id--employe');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-vehicules--vehicule_id--employe"
                    onclick="cancelTryOut('GETapi-vehicules--vehicule_id--employe');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-vehicules--vehicule_id--employe"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/vehicules/{vehicule_id}/employe</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-vehicules--vehicule_id--employe"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-vehicules--vehicule_id--employe"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>vehicule_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="vehicule_id"                data-endpoint="GETapi-vehicules--vehicule_id--employe"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vehicule. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-vehicules--vehicule_id--trajets">GET /api/vehicules/{vehicule}/trajets
Récupère tous les trajets pour un véhicule donné</h2>

<p>
</p>



<span id="example-requests-GETapi-vehicules--vehicule_id--trajets">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/vehicules/1/trajets" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules/1/trajets"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-vehicules--vehicule_id--trajets">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Server Error&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-vehicules--vehicule_id--trajets" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-vehicules--vehicule_id--trajets"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-vehicules--vehicule_id--trajets"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-vehicules--vehicule_id--trajets" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-vehicules--vehicule_id--trajets">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-vehicules--vehicule_id--trajets" data-method="GET"
      data-path="api/vehicules/{vehicule_id}/trajets"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-vehicules--vehicule_id--trajets', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-vehicules--vehicule_id--trajets"
                    onclick="tryItOut('GETapi-vehicules--vehicule_id--trajets');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-vehicules--vehicule_id--trajets"
                    onclick="cancelTryOut('GETapi-vehicules--vehicule_id--trajets');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-vehicules--vehicule_id--trajets"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/vehicules/{vehicule_id}/trajets</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-vehicules--vehicule_id--trajets"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-vehicules--vehicule_id--trajets"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>vehicule_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="vehicule_id"                data-endpoint="GETapi-vehicules--vehicule_id--trajets"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vehicule. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-vehicules-modele--modele-">GET /api/vehicules/modele/{modele}
Lister tous les véhicules pour un modèle donné</h2>

<p>
</p>



<span id="example-requests-GETapi-vehicules-modele--modele-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/vehicules/modele/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/vehicules/modele/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-vehicules-modele--modele-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;modele&quot;: &quot;architecto&quot;,
    &quot;nombre_vehicules&quot;: 0,
    &quot;vehicules&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-vehicules-modele--modele-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-vehicules-modele--modele-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-vehicules-modele--modele-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-vehicules-modele--modele-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-vehicules-modele--modele-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-vehicules-modele--modele-" data-method="GET"
      data-path="api/vehicules/modele/{modele}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-vehicules-modele--modele-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-vehicules-modele--modele-"
                    onclick="tryItOut('GETapi-vehicules-modele--modele-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-vehicules-modele--modele-"
                    onclick="cancelTryOut('GETapi-vehicules-modele--modele-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-vehicules-modele--modele-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/vehicules/modele/{modele}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-vehicules-modele--modele-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-vehicules-modele--modele-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>modele</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="modele"                data-endpoint="GETapi-vehicules-modele--modele-"
               value="architecto"
               data-component="url">
    <br>
<p>The modele. Example: <code>architecto</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
