import { Link } from 'react-router-dom';
import { Nav } from './Nav.jsx';

export function Header({ links, children }) {
    return (
        <header className="header">
            <Link className="header__logo" to="/">
                SneakerDrop
            </Link>
            <Nav links={links}>{children}</Nav>
        </header>
    );
}
