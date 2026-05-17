<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* discord/index.html.twig */
class __TwigTemplate_f85a664cee78c2e81e3cab9f21a01873 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "discord/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "discord/index.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Discord Clone Symfony</title>
    <link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("style.css"), "html", null, true);
        yield "\">
    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap\" rel=\"stylesheet\">
</head>
<body>
    <!-- Serveurs virtuels (purement décoratif pour faire \"Discord\") -->
    <div class=\"server-sidebar\">
        <div class=\"server-icon active\" title=\"Accueil\">
            <img src=\"https://assets-global.website-files.com/6257adef93867e50d84d30e2/636e0a6a49cf127bf92de1e2_icon_clyde_blurple_RGB.png\" alt=\"Discord\">
        </div>
        <div class=\"server-separator\"></div>
        <div class=\"server-icon\" title=\"Mon Super Serveur\">M</div>
    </div>

    <!-- Sidebar des salons -->
    <div class=\"sidebar\">
        <div class=\"sidebar-header\">
            Le Serveur de ";
        // line 25
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 25, $this->source); })()), "user", [], "any", false, false, false, 25)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 25, $this->source); })()), "user", [], "any", false, false, false, 25), "username", [], "any", false, false, false, 25), "html", null, true);
        } else {
            yield "Visiteur";
        }
        // line 26
        yield "        </div>
        <div class=\"channel-list\">
            <h3 class=\"category-title\">Salons textuels</h3>
            ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["channels"]) || array_key_exists("channels", $context) ? $context["channels"] : (function () { throw new RuntimeError('Variable "channels" does not exist.', 29, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["channel"]) {
            // line 30
            yield "                <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_discord_home", ["channel_id" => CoreExtension::getAttribute($this->env, $this->source, $context["channel"], "id", [], "any", false, false, false, 30)]), "html", null, true);
            yield "\" class=\"channel ";
            if (((isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 30, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 30, $this->source); })()), "id", [], "any", false, false, false, 30) == CoreExtension::getAttribute($this->env, $this->source, $context["channel"], "id", [], "any", false, false, false, 30)))) {
                yield "active";
            }
            yield "\">
                    <span class=\"hashtag\">#</span> ";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["channel"], "name", [], "any", false, false, false, 31), "html", null, true);
            yield "
                </a>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['channel'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 34
        yield "            
            <form action=\"";
        // line 35
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_discord_new_channel");
        yield "\" method=\"POST\" class=\"new-channel-form\">
                <input type=\"text\" name=\"channel_name\" placeholder=\"nouveau-salon\" required>
                <button type=\"submit\">+</button>
            </form>
        </div>
        <div class=\"user-panel\">
            <div class=\"user-info\">
                <div class=\"avatar\">
                    <img src=\"https://cdn.discordapp.com/embed/avatars/0.png\" alt=\"Avatar\">
                </div>
                <div class=\"username-wrap\">
                    <div class=\"username\">";
        // line 46
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 46, $this->source); })()), "user", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 46, $this->source); })()), "user", [], "any", false, false, false, 46), "username", [], "any", false, false, false, 46), "html", null, true);
        } else {
            yield "Non connecté";
        }
        yield "</div>
                    <div class=\"status\">En ligne</div>
                </div>
            </div>
            ";
        // line 50
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 50, $this->source); })()), "user", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 51
            yield "                <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\" class=\"logout-btn\" title=\"Déconnexion\">✖</a>
            ";
        } else {
            // line 53
            yield "                <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"logout-btn\" title=\"Connexion\" style=\"text-decoration:none;\">→</a>
            ";
        }
        // line 55
        yield "        </div>
    </div>

    <!-- Contenu principal -->
    <div class=\"main-content\">
        ";
        // line 60
        if ((($tmp = (isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 60, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 61
            yield "            <div class=\"chat-header\">
                <span class=\"hashtag\">#</span> ";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 62, $this->source); })()), "name", [], "any", false, false, false, 62), "html", null, true);
            yield "
            </div>
            <div class=\"messages\" id=\"messages-container\">
                <div class=\"welcome-message\">
                    <h1>Bienvenue dans #";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 66, $this->source); })()), "name", [], "any", false, false, false, 66), "html", null, true);
            yield " !</h1>
                    <p>C'est le début du salon #";
            // line 67
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 67, $this->source); })()), "name", [], "any", false, false, false, 67), "html", null, true);
            yield ".</p>
                </div>
                
                ";
            // line 70
            $context["last_user_id"] = null;
            // line 71
            yield "                ";
            $context["last_time"] = null;
            // line 72
            yield "                
                ";
            // line 73
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["messages"]) || array_key_exists("messages", $context) ? $context["messages"] : (function () { throw new RuntimeError('Variable "messages" does not exist.', 73, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["msg"]) {
                // line 74
                yield "                    ";
                $context["time_diff"] = (((($tmp = (isset($context["last_time"]) || array_key_exists("last_time", $context) ? $context["last_time"] : (function () { throw new RuntimeError('Variable "last_time" does not exist.', 74, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "createdAt", [], "any", false, false, false, 74), "timestamp", [], "any", false, false, false, 74) - CoreExtension::getAttribute($this->env, $this->source, (isset($context["last_time"]) || array_key_exists("last_time", $context) ? $context["last_time"] : (function () { throw new RuntimeError('Variable "last_time" does not exist.', 74, $this->source); })()), "timestamp", [], "any", false, false, false, 74))) : (999));
                // line 75
                yield "                    ";
                $context["is_same_user"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "author", [], "any", false, false, false, 75), "id", [], "any", false, false, false, 75) == (isset($context["last_user_id"]) || array_key_exists("last_user_id", $context) ? $context["last_user_id"] : (function () { throw new RuntimeError('Variable "last_user_id" does not exist.', 75, $this->source); })())) && ((isset($context["time_diff"]) || array_key_exists("time_diff", $context) ? $context["time_diff"] : (function () { throw new RuntimeError('Variable "time_diff" does not exist.', 75, $this->source); })()) < 300));
                // line 76
                yield "                    
                    <div class=\"message ";
                // line 77
                if ((($tmp = (isset($context["is_same_user"]) || array_key_exists("is_same_user", $context) ? $context["is_same_user"] : (function () { throw new RuntimeError('Variable "is_same_user" does not exist.', 77, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "compact";
                }
                yield "\">
                        ";
                // line 78
                if ((($tmp =  !(isset($context["is_same_user"]) || array_key_exists("is_same_user", $context) ? $context["is_same_user"] : (function () { throw new RuntimeError('Variable "is_same_user" does not exist.', 78, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 79
                    yield "                            <div class=\"avatar\">
                                <img src=\"https://cdn.discordapp.com/embed/avatars/";
                    // line 80
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "author", [], "any", false, false, false, 80), "id", [], "any", false, false, false, 80) % 5), "html", null, true);
                    yield ".png\" alt=\"Avatar\">
                            </div>
                        ";
                } else {
                    // line 83
                    yield "                            <div class=\"avatar-spacer\">
                                <span class=\"time-hover\">";
                    // line 84
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "createdAt", [], "any", false, false, false, 84), "H:i"), "html", null, true);
                    yield "</span>
                            </div>
                        ";
                }
                // line 87
                yield "                        
                        <div class=\"message-content\">
                            ";
                // line 89
                if ((($tmp =  !(isset($context["is_same_user"]) || array_key_exists("is_same_user", $context) ? $context["is_same_user"] : (function () { throw new RuntimeError('Variable "is_same_user" does not exist.', 89, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 90
                    yield "                                <div class=\"message-header\">
                                    <span class=\"author\">";
                    // line 91
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "author", [], "any", false, false, false, 91), "username", [], "any", false, false, false, 91), "html", null, true);
                    yield "</span>
                                    <span class=\"date\">
                                        ";
                    // line 93
                    if (($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "createdAt", [], "any", false, false, false, 93), "d/m/Y") == $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "d/m/Y"))) {
                        // line 94
                        yield "                                            Aujourd'hui à ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "createdAt", [], "any", false, false, false, 94), "H:i"), "html", null, true);
                        yield "
                                        ";
                    } else {
                        // line 96
                        yield "                                            ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "createdAt", [], "any", false, false, false, 96), "d/m/Y H:i"), "html", null, true);
                        yield "
                                        ";
                    }
                    // line 98
                    yield "                                    </span>
                                </div>
                            ";
                }
                // line 101
                yield "                            <div class=\"content\">";
                yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "content", [], "any", false, false, false, 101), "html", null, true));
                yield "</div>
                        </div>
                    </div>
                    ";
                // line 104
                $context["last_user_id"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "author", [], "any", false, false, false, 104), "id", [], "any", false, false, false, 104);
                // line 105
                yield "                    ";
                $context["last_time"] = CoreExtension::getAttribute($this->env, $this->source, $context["msg"], "createdAt", [], "any", false, false, false, 105);
                // line 106
                yield "                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['msg'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 107
            yield "            </div>
            <div class=\"message-input-container\">
                <form action=\"";
            // line 109
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_discord_new_message", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 109, $this->source); })()), "id", [], "any", false, false, false, 109)]), "html", null, true);
            yield "\" method=\"POST\">
                    <input type=\"text\" name=\"content\" class=\"message-input\" placeholder=\"Envoyer un message dans #";
            // line 110
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["current_channel"]) || array_key_exists("current_channel", $context) ? $context["current_channel"] : (function () { throw new RuntimeError('Variable "current_channel" does not exist.', 110, $this->source); })()), "name", [], "any", false, false, false, 110), "html", null, true);
            yield "\" required autocomplete=\"off\" autofocus ";
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 110, $this->source); })()), "user", [], "any", false, false, false, 110)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled placeholder=\"Connectez-vous pour parler\"";
            }
            yield ">
                </form>
            </div>
        ";
        } else {
            // line 114
            yield "            <div style=\"flex: 1; display: flex; justify-content: center; align-items: center; color: #949ba4; flex-direction: column; gap: 10px;\">
                <img src=\"https://discord.com/assets/1f0bfc0865d324c2587920a7d80c609b.png\" alt=\"No channels\" width=\"300\">
                <h2>Aucun salon textuel</h2>
                <p>Créez un salon sur la gauche pour commencer à discuter !</p>
            </div>
        ";
        }
        // line 120
        yield "    </div>

    <script>
        // Auto-scroll en bas de la page
        const messagesContainer = document.getElementById('messages-container');
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    </script>
</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "discord/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  306 => 120,  298 => 114,  287 => 110,  283 => 109,  279 => 107,  273 => 106,  270 => 105,  268 => 104,  261 => 101,  256 => 98,  250 => 96,  244 => 94,  242 => 93,  237 => 91,  234 => 90,  232 => 89,  228 => 87,  222 => 84,  219 => 83,  213 => 80,  210 => 79,  208 => 78,  202 => 77,  199 => 76,  196 => 75,  193 => 74,  189 => 73,  186 => 72,  183 => 71,  181 => 70,  175 => 67,  171 => 66,  164 => 62,  161 => 61,  159 => 60,  152 => 55,  146 => 53,  140 => 51,  138 => 50,  127 => 46,  113 => 35,  110 => 34,  101 => 31,  92 => 30,  88 => 29,  83 => 26,  77 => 25,  56 => 7,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Discord Clone Symfony</title>
    <link rel=\"stylesheet\" href=\"{{ asset('style.css') }}\">
    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap\" rel=\"stylesheet\">
</head>
<body>
    <!-- Serveurs virtuels (purement décoratif pour faire \"Discord\") -->
    <div class=\"server-sidebar\">
        <div class=\"server-icon active\" title=\"Accueil\">
            <img src=\"https://assets-global.website-files.com/6257adef93867e50d84d30e2/636e0a6a49cf127bf92de1e2_icon_clyde_blurple_RGB.png\" alt=\"Discord\">
        </div>
        <div class=\"server-separator\"></div>
        <div class=\"server-icon\" title=\"Mon Super Serveur\">M</div>
    </div>

    <!-- Sidebar des salons -->
    <div class=\"sidebar\">
        <div class=\"sidebar-header\">
            Le Serveur de {% if app.user %}{{ app.user.username }}{% else %}Visiteur{% endif %}
        </div>
        <div class=\"channel-list\">
            <h3 class=\"category-title\">Salons textuels</h3>
            {% for channel in channels %}
                <a href=\"{{ path('app_discord_home', {'channel_id': channel.id}) }}\" class=\"channel {% if current_channel and current_channel.id == channel.id %}active{% endif %}\">
                    <span class=\"hashtag\">#</span> {{ channel.name }}
                </a>
            {% endfor %}
            
            <form action=\"{{ path('app_discord_new_channel') }}\" method=\"POST\" class=\"new-channel-form\">
                <input type=\"text\" name=\"channel_name\" placeholder=\"nouveau-salon\" required>
                <button type=\"submit\">+</button>
            </form>
        </div>
        <div class=\"user-panel\">
            <div class=\"user-info\">
                <div class=\"avatar\">
                    <img src=\"https://cdn.discordapp.com/embed/avatars/0.png\" alt=\"Avatar\">
                </div>
                <div class=\"username-wrap\">
                    <div class=\"username\">{% if app.user %}{{ app.user.username }}{% else %}Non connecté{% endif %}</div>
                    <div class=\"status\">En ligne</div>
                </div>
            </div>
            {% if app.user %}
                <a href=\"{{ path('app_logout') }}\" class=\"logout-btn\" title=\"Déconnexion\">✖</a>
            {% else %}
                <a href=\"{{ path('app_login') }}\" class=\"logout-btn\" title=\"Connexion\" style=\"text-decoration:none;\">→</a>
            {% endif %}
        </div>
    </div>

    <!-- Contenu principal -->
    <div class=\"main-content\">
        {% if current_channel %}
            <div class=\"chat-header\">
                <span class=\"hashtag\">#</span> {{ current_channel.name }}
            </div>
            <div class=\"messages\" id=\"messages-container\">
                <div class=\"welcome-message\">
                    <h1>Bienvenue dans #{{ current_channel.name }} !</h1>
                    <p>C'est le début du salon #{{ current_channel.name }}.</p>
                </div>
                
                {% set last_user_id = null %}
                {% set last_time = null %}
                
                {% for msg in messages %}
                    {% set time_diff = last_time ? (msg.createdAt.timestamp - last_time.timestamp) : 999 %}
                    {% set is_same_user = (msg.author.id == last_user_id and time_diff < 300) %}
                    
                    <div class=\"message {% if is_same_user %}compact{% endif %}\">
                        {% if not is_same_user %}
                            <div class=\"avatar\">
                                <img src=\"https://cdn.discordapp.com/embed/avatars/{{ msg.author.id % 5 }}.png\" alt=\"Avatar\">
                            </div>
                        {% else %}
                            <div class=\"avatar-spacer\">
                                <span class=\"time-hover\">{{ msg.createdAt|date('H:i') }}</span>
                            </div>
                        {% endif %}
                        
                        <div class=\"message-content\">
                            {% if not is_same_user %}
                                <div class=\"message-header\">
                                    <span class=\"author\">{{ msg.author.username }}</span>
                                    <span class=\"date\">
                                        {% if msg.createdAt|date('d/m/Y') == 'now'|date('d/m/Y') %}
                                            Aujourd'hui à {{ msg.createdAt|date('H:i') }}
                                        {% else %}
                                            {{ msg.createdAt|date('d/m/Y H:i') }}
                                        {% endif %}
                                    </span>
                                </div>
                            {% endif %}
                            <div class=\"content\">{{ msg.content|nl2br }}</div>
                        </div>
                    </div>
                    {% set last_user_id = msg.author.id %}
                    {% set last_time = msg.createdAt %}
                {% endfor %}
            </div>
            <div class=\"message-input-container\">
                <form action=\"{{ path('app_discord_new_message', {'id': current_channel.id}) }}\" method=\"POST\">
                    <input type=\"text\" name=\"content\" class=\"message-input\" placeholder=\"Envoyer un message dans #{{ current_channel.name }}\" required autocomplete=\"off\" autofocus {% if not app.user %}disabled placeholder=\"Connectez-vous pour parler\"{% endif %}>
                </form>
            </div>
        {% else %}
            <div style=\"flex: 1; display: flex; justify-content: center; align-items: center; color: #949ba4; flex-direction: column; gap: 10px;\">
                <img src=\"https://discord.com/assets/1f0bfc0865d324c2587920a7d80c609b.png\" alt=\"No channels\" width=\"300\">
                <h2>Aucun salon textuel</h2>
                <p>Créez un salon sur la gauche pour commencer à discuter !</p>
            </div>
        {% endif %}
    </div>

    <script>
        // Auto-scroll en bas de la page
        const messagesContainer = document.getElementById('messages-container');
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    </script>
</body>
</html>
", "discord/index.html.twig", "C:\\wamp64\\www\\Projet_discord\\templates\\discord\\index.html.twig");
    }
}
