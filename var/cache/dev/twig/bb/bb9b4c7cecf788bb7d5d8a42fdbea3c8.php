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

/* security/login.html.twig */
class __TwigTemplate_b79042edcb5af0d83200a77a988bed77 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Connexion Discord</title>
    <link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("style.css"), "html", null, true);
        yield "\">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #313338; margin: 0; font-family: 'Inter', sans-serif; }
        .auth-container { background-color: #313338; padding: 32px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); width: 100%; max-width: 480px; box-sizing: border-box; text-align: center; }
        .auth-title { color: white; margin-top: 0; font-size: 24px; font-weight: 600; }
        .auth-subtitle { color: #b5bac1; font-size: 16px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; color: #b5bac1; font-size: 12px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
        .form-group input { width: 100%; background-color: #1e1f22; border: none; color: white; padding: 10px; border-radius: 3px; font-size: 16px; box-sizing: border-box; }
        .form-group input:focus { outline: none; }
        .btn-submit { background-color: #5865f2; color: white; border: none; width: 100%; padding: 10px; border-radius: 3px; font-size: 16px; font-weight: 500; cursor: pointer; transition: background-color 0.2s; }
        .btn-submit:hover { background-color: #4752c4; }
        .auth-links { margin-top: 10px; text-align: left; }
        .auth-links a { color: #00a8fc; text-decoration: none; font-size: 14px; }
        .auth-links a:hover { text-decoration: underline; }
        .alert-error { background-color: #f23f42; color: white; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: left; font-size: 14px;}
    </style>
</head>
<body>
    <div class=\"auth-container\">
        <h2 class=\"auth-title\">Te revoilà !</h2>
        <p class=\"auth-subtitle\">Nous sommes si heureux de te revoir !</p>
        
        <form method=\"post\">
            ";
        // line 31
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 31, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 32
            yield "                <div class=\"alert-error\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 32, $this->source); })()), "messageKey", [], "any", false, false, false, 32), CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 32, $this->source); })()), "messageData", [], "any", false, false, false, 32), "security"), "html", null, true);
            yield "</div>
            ";
        }
        // line 34
        yield "
            <div class=\"form-group\">
                <label for=\"username\">E-mail</label>
                <input type=\"email\" value=\"";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 37, $this->source); })()), "html", null, true);
        yield "\" name=\"_username\" id=\"username\" class=\"form-control\" autocomplete=\"email\" required autofocus>
            </div>
            
            <div class=\"form-group\">
                <label for=\"password\">Mot de passe</label>
                <input type=\"password\" name=\"_password\" id=\"password\" class=\"form-control\" autocomplete=\"current-password\" required>
            </div>

            <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

            <button class=\"btn-submit\" type=\"submit\">Se connecter</button>
            
            <div class=\"auth-links\" style=\"margin-top:20px;\">
                <span style=\"color:#949ba4; font-size:14px;\">Besoin d'un compte ?</span> <a href=\"";
        // line 50
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
        yield "\">S'inscrire</a>
            </div>
        </form>
    </div>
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
        return "security/login.html.twig";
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
        return array (  115 => 50,  107 => 45,  96 => 37,  91 => 34,  85 => 32,  83 => 31,  56 => 7,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Connexion Discord</title>
    <link rel=\"stylesheet\" href=\"{{ asset('style.css') }}\">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #313338; margin: 0; font-family: 'Inter', sans-serif; }
        .auth-container { background-color: #313338; padding: 32px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); width: 100%; max-width: 480px; box-sizing: border-box; text-align: center; }
        .auth-title { color: white; margin-top: 0; font-size: 24px; font-weight: 600; }
        .auth-subtitle { color: #b5bac1; font-size: 16px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; color: #b5bac1; font-size: 12px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
        .form-group input { width: 100%; background-color: #1e1f22; border: none; color: white; padding: 10px; border-radius: 3px; font-size: 16px; box-sizing: border-box; }
        .form-group input:focus { outline: none; }
        .btn-submit { background-color: #5865f2; color: white; border: none; width: 100%; padding: 10px; border-radius: 3px; font-size: 16px; font-weight: 500; cursor: pointer; transition: background-color 0.2s; }
        .btn-submit:hover { background-color: #4752c4; }
        .auth-links { margin-top: 10px; text-align: left; }
        .auth-links a { color: #00a8fc; text-decoration: none; font-size: 14px; }
        .auth-links a:hover { text-decoration: underline; }
        .alert-error { background-color: #f23f42; color: white; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: left; font-size: 14px;}
    </style>
</head>
<body>
    <div class=\"auth-container\">
        <h2 class=\"auth-title\">Te revoilà !</h2>
        <p class=\"auth-subtitle\">Nous sommes si heureux de te revoir !</p>
        
        <form method=\"post\">
            {% if error %}
                <div class=\"alert-error\">{{ error.messageKey|trans(error.messageData, 'security') }}</div>
            {% endif %}

            <div class=\"form-group\">
                <label for=\"username\">E-mail</label>
                <input type=\"email\" value=\"{{ last_username }}\" name=\"_username\" id=\"username\" class=\"form-control\" autocomplete=\"email\" required autofocus>
            </div>
            
            <div class=\"form-group\">
                <label for=\"password\">Mot de passe</label>
                <input type=\"password\" name=\"_password\" id=\"password\" class=\"form-control\" autocomplete=\"current-password\" required>
            </div>

            <input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token('authenticate') }}\">

            <button class=\"btn-submit\" type=\"submit\">Se connecter</button>
            
            <div class=\"auth-links\" style=\"margin-top:20px;\">
                <span style=\"color:#949ba4; font-size:14px;\">Besoin d'un compte ?</span> <a href=\"{{ path('app_register') }}\">S'inscrire</a>
            </div>
        </form>
    </div>
</body>
</html>
", "security/login.html.twig", "C:\\wamp64\\www\\Projet_discord\\templates\\security\\login.html.twig");
    }
}
