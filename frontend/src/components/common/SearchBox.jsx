import Icon from './Icon.jsx';

export default function SearchBox({ value, onChange, placeholder = 'Buscar...' }) {
  return (
    <label className="search-box">
      <span>Buscar</span>
      <div className="search-box__control">
        <Icon name="search" size={18} />
        <input
          type="search"
          value={value}
          onChange={(event) => onChange(event.target.value)}
          placeholder={placeholder}
        />
      </div>
    </label>
  );
}
