<x-layout title="Welcome to Larafony">
<div style="max-width: 800px; margin: 50px auto; padding: 40px; background: white; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="color: #1e293b; font-size: 2.5rem; margin-bottom: 10px;">
            Larafony
        </h1>
        <p style="color: #64748b; font-size: 1.1rem;">
            Modern PHP 8.5 Framework
        </p>
    </div>

    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 12px; margin-bottom: 30px;">
        <h2 style="color: white; font-size: 1.3rem; margin-bottom: 10px;">Your app is ready!</h2>
        <p style="color: rgba(255,255,255,0.9); margin: 0;">
            Start building something amazing with Larafony.
        </p>
    </div>

    <div style="background: #f8fafc; padding: 25px; border-radius: 12px; margin-bottom: 30px;">
        <h3 style="color: #334155; margin-bottom: 15px;">Getting Started</h3>

        <div style="margin-bottom: 20px;">
            <h4 style="color: #475569; margin-bottom: 8px;">1. Create a Controller</h4>
            <p style="color: #64748b; margin-bottom: 10px;">
                Add your controllers in <code>src/Controllers/</code>
            </p>
            <pre><code>#[Route('/hello', 'GET')]
public function hello(): ResponseInterface
{
    return $this->render('hello');
}</code></pre>
        </div>

        <div style="margin-bottom: 20px;">
            <h4 style="color: #475569; margin-bottom: 8px;">2. Create a View</h4>
            <p style="color: #64748b; margin-bottom: 10px;">
                Add Blade templates in <code>resources/views/blade/</code>
            </p>
            <pre><code>&lt;x-layout title="Hello"&gt;
    &lt;h1&gt;Hello, World!&lt;/h1&gt;
&lt;/x-layout&gt;</code></pre>
        </div>

        <div>
            <h4 style="color: #475569; margin-bottom: 8px;">3. Run the Server</h4>
            <pre><code>composer serve</code></pre>
        </div>
    </div>

    <div style="background: #fef3c7; padding: 20px; border-radius: 12px; border-left: 4px solid #f59e0b; margin-bottom: 30px;">
        <h4 style="color: #92400e; margin-bottom: 8px;">Next Steps</h4>
        <ul style="color: #78350f; margin: 0; padding-left: 20px;">
            <li>Configure your database in <code>.env</code></li>
            <li>Create models in <code>src/Models/</code></li>
            <li>Add middleware in <code>src/Middleware/</code></li>
        </ul>
    </div>

    <div style="background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%); padding: 20px 25px; border-radius: 12px; margin-bottom: 30px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
            <div>
                <p style="color: white; font-weight: 600; margin: 0 0 5px 0;">Want to understand your users?</p>
                <p style="color: rgba(255,255,255,0.85); margin: 0; font-size: 0.95rem;">
                    Record user sessions and see exactly how they interact with your app.
                </p>
            </div>
            <a href="https://record-it.eu" target="_blank" style="background: white; color: #6366f1; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; white-space: nowrap;">
                Try Record-it
            </a>
        </div>
    </div>

    <div style="text-align: center; padding-top: 20px; border-top: 1px solid #e2e8f0;">
        <p style="color: #94a3b8; font-size: 0.9rem;">
            Built with Larafony Framework &bull; PHP 8.5
        </p>
        <p style="margin-top: 10px;">
            <a href="https://larafony.com" style="color: #667eea; text-decoration: none;">Documentation</a>
            &nbsp;&bull;&nbsp;
            <a href="https://github.com/DJWeb-Damian-Jozwiak/larafony" style="color: #667eea; text-decoration: none;">GitHub</a>
            &nbsp;&bull;&nbsp;
            <a href="https://record-it.eu" style="color: #667eea; text-decoration: none;">Record-it</a>
        </p>
    </div>
</div>
</x-layout>
