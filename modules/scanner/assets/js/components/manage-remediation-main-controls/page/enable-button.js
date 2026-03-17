import ReloadIcon from '@elementor/icons/ReloadIcon';
import Button from '@elementor/ui/Button';
import { __ } from '@wordpress/i18n';
import { useManageActions } from '@ea11y-apps/scanner/hooks/use-manage-actions';

export const EnableButton = () => {
	const { updateAllRemediationForPage } = useManageActions();
	return (
		<Button
			startIcon={<ReloadIcon />}
			size="small"
			color="info"
			variant="text"
			onClick={updateAllRemediationForPage(true)}
		>
			{__('Enable all', 'pojo-accessibility')}
		</Button>
	);
};
