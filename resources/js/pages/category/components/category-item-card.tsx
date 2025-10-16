import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { FC } from 'react';
import { Category } from '@/types/category';

type Props = {
  category: Category;
  className?: string;
};

const CategoryItemCard: FC<Props> = ({ category, className }) => {
  return (
    <Card className={className}>
      <CardHeader>
        <CardTitle>{ category.name }</CardTitle>
        <CardDescription>
            ID: { category.id }
        </CardDescription>
      </CardHeader>
    </Card>
  );
};

export default CategoryItemCard;
