import { NavLink } from 'react-router-dom';

export function Nav({ links, children }) {
    return (
        <nav className="nav" aria-label="Основна навігація">
            {links.map(link => (
                <NavLink
                    key={link.to}
                    to={link.to}
                    end={link.end}
                    className={({ isActive }) => `nav__link${isActive ? ' nav__link--active' : ''}`}
                >
                    {link.label}
                </NavLink>
            ))}
            {children}
        </nav>
    );
}
