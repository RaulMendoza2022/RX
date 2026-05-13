import Icon from './Icon.jsx';

export default function PageHeader({ title, description, actionLabel, onAction }) {
  return (
    <div className="page-header page-header--with-action">
      <div>
        <h2>{title}</h2>
        {description ? <p>{description}</p> : null}
      </div>
      {actionLabel ? (
        <button type="button" className="button-primary btn btn-primary" onClick={onAction}>
          <Icon name="plus" size={18} />
          {actionLabel}
        </button>
      ) : null}
    </div>
  );
}
