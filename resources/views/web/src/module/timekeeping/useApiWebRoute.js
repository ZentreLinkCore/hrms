const modules = import.meta.glob('./**/webRoute.js', { eager: true });

const routes = Object.values(modules).flatMap((mod) =>
  Array.isArray(mod.default) ? mod.default : [mod.default]
);

export default routes;