<?php
	namespace App\Modules\Admin\Middlewares;

	use Psr\Http\Message\ResponseInterface;
	use Psr\Http\Message\ServerRequestInterface;
	use Psr\Http\Server\RequestHandlerInterface;

	class AdminMiddleware
	{
		/**
		 * Requires "admin.access", then calls boot_admin() on every module.
		 * @param      ServerRequestInterface  $request  Current request
		 * @param      RequestHandlerInterface  $handler  Next handler
		 * @return     ResponseInterface
		 */
		public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
		{
			//nobody enters if no resolver knows the permission
			if(!\App\System\Authorization\Authorizer::allows("admin.access", \Auth::user())) {
				abort(403);
			}
			foreach(\App\System\Project::get()->getModules() as $module) {
				if(method_exists($module, "boot_admin")) {
					(new $module)->boot_admin();
				}
			}
			return $handler->handle($request);
		}
	}