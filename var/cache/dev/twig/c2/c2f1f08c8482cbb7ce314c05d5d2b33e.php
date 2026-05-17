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

/* registration/register.html.twig */
class __TwigTemplate_094f35a3eedbabe9fce5b44a2fa6ed85 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Inscription Discord</title>
    <link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("style.css"), "html", null, true);
        yield "\">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #313338; margin: 0; font-family: 'Inter', sans-serif; }
        .auth-container { background-color: #313338; padding: 32px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); width: 100%; max-width: 480px; box-sizing: border-box; text-align: center; }
        .auth-title { color: white; margin-top: 0; font-size: 24px; font-weight: 600; margin-bottom: 20px;}
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; color: #b5bac1; font-size: 12px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
        .form-group input { width: 100%; background-color: #1e1f22; border: none; color: white; padding: 10px; border-radius: 3px; font-size: 16px; box-sizing: border-box; }
        .form-group input:focus { outline: none; }
        .btn-submit { background-color: #5865f2; color: white; border: none; width: 100%; padding: 10px; border-radius: 3px; font-size: 16px; font-weight: 500; cursor: pointer; transition: background-color 0.2s; }
        .btn-submit:hover { background-color: #4752c4; }
        .auth-links { margin-top: 20px; text-align: left; }
        .auth-links a { color: #00a8fc; text-decoration: none; font-size: 14px; }
        .auth-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class=\"auth-container\">
        <h2 class=\"auth-title\">Créer un compte</h2>
        
        <form method=\"post\">
            <div class=\"form-group\">
                <label for=\"email\">E-mail</label>
                <input type=\"email\" name=\"email\" id=\"email\" required autofocus>
            </div>
            
            <div class=\"form-group\">
                <label for=\"username\">Nom d'utilisateur</label>
                <input type=\"text\" name=\"username\" id=\"username\" required>
            </div>
            
            <div class=\"form-group\">
                <label for=\"password\">Mot de passe</label>
                <input type=\"password\" name=\"password\" id=\"password\" required minlength=\"6\">
            </div>

            <button class=\"btn-submit\" type=\"submit\">Continuer</button>
            
            <div class=\"auth-links\">
                <a href=\"";
        // line 46
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\">Tu as déjà un compte ?</a>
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
        return "registration/register.html.twig";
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
        return array (  98 => 46,  56 => 7,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Inscription Discord</title>
    <link rel=\"stylesheet\" href=\"{{ asset('style.css') }}\">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #313338; margin: 0; font-family: 'Inter', sans-serif; }
        .auth-container { background-color: #313338; padding: 32px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); width: 100%; max-width: 480px; box-sizing: border-box; text-align: center; }
        .auth-title { color: white; margin-top: 0; font-size: 24px; font-weight: 600; margin-bottom: 20px;}
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; color: #b5bac1; font-size: 12px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
        .form-group input { width: 100%; background-color: #1e1f22; border: none; color: white; padding: 10px; border-radius: 3px; font-size: 16px; box-sizing: border-box; }
        .form-group input:focus { outline: none; }
        .btn-submit { background-color: #5865f2; color: white; border: none; width: 100%; padding: 10px; border-radius: 3px; font-size: 16px; font-weight: 500; cursor: pointer; transition: background-color 0.2s; }
        .btn-submit:hover { background-color: #4752c4; }
        .auth-links { margin-top: 20px; text-align: left; }
        .auth-links a { color: #00a8fc; text-decoration: none; font-size: 14px; }
        .auth-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class=\"auth-container\">
        <h2 class=\"auth-title\">Créer un compte</h2>
        
        <form method=\"post\">
            <div class=\"form-group\">
                <label for=\"email\">E-mail</label>
                <input type=\"email\" name=\"email\" id=\"email\" required autofocus>
            </div>
            
            <div class=\"form-group\">
                <label for=\"username\">Nom d'utilisateur</label>
                <input type=\"text\" name=\"username\" id=\"username\" required>
            </div>
            
            <div class=\"form-group\">
                <label for=\"password\">Mot de passe</label>
                <input type=\"password\" name=\"password\" id=\"password\" required minlength=\"6\">
            </div>

            <button class=\"btn-submit\" type=\"submit\">Continuer</button>
            
            <div class=\"auth-links\">
                <a href=\"{{ path('app_login') }}\">Tu as déjà un compte ?</a>
            </div>
        </form>
    </div>
</body>
</html>
", "registration/register.html.twig", "C:\\wamp64\\www\\Projet_discord\\templates\\registration\\register.html.twig");
    }
}
