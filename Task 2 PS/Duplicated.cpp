#include <iostream>
#include <vector>
using namespace std;

void removeDuplicatedArray(vector<int> oldarr)
{
    vector<int> newarr;
    for (int i = 0; i < oldarr.size(); i++)
    {
        bool flag = false;
        for (int j = 0; j < newarr.size(); j++)
        {
            if (oldarr[i] == newarr[j])
            {
                flag = true;
                break;
            }
        }

        if (!flag)
        {
            newarr.push_back(oldarr[i]);
        }
    }

    for (int i = 0; i < newarr.size(); i++)
    {
        cout << newarr[i] << " ";
    }
}

int main()
{
    vector<int> arr = {1, 2, 2, 3, 4, 3, 5};

    removeDuplicatedArray(arr);

    return 0;
}